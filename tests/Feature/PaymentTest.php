<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\OrderPaid;
use App\Services\MehmedPay\MehmedPayClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private const string GATEWAY = 'https://secure.mehmedpay.online/api';

    protected function setUp(): void
    {
        parent::setUp();
        $this->app->instance(MehmedPayClient::class, new MehmedPayClient('test-key', self::GATEWAY));
        Http::preventStrayRequests();
        Notification::fake();
    }

    /** @param array<string, mixed> $overrides */
    private function gatewaySays(Order $order, array $overrides = []): void
    {
        Http::fake([self::GATEWAY.'/payment/verify' => Http::response([
            'amount' => '550.00', 'transaction_id' => 'TRX12345', 'payment_method' => 'bkash', 'status' => 'COMPLETED',
            'metadata' => json_encode(['order_id' => $order->public_id]), ...$overrides,
        ])]);
    }

    public function test_checkout_needs_login_and_takes_the_price_from_the_database(): void
    {
        $package = Package::factory()->create();
        $this->get("/checkout/{$package->id}")->assertRedirect('/login');

        $this->actingAs($user = User::factory()->create());
        $this->get("/checkout/{$package->id}")->assertOk();
        $this->post("/checkout/{$package->id}", ['contact_phone' => '01700000000', 'amount_minor' => 1, 'status' => 'paid'])->assertRedirect();

        $order = Order::sole();
        $this->assertSame([55000, OrderStatus::Pending, $user->id], [$order->amount_minor, $order->status, $order->user_id]);
        $this->get("/orders/{$order->public_id}")->assertOk();
    }

    public function test_hidden_packages_cannot_be_ordered(): void
    {
        $package = Package::factory()->create(['is_active' => false]);
        $this->actingAs(User::factory()->create())->post("/checkout/{$package->id}", ['contact_phone' => '01700000000'])->assertNotFound();
    }

    public function test_customers_cannot_touch_each_others_orders(): void
    {
        $order = Order::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->get("/orders/{$order->public_id}")->assertForbidden();
        $this->post("/orders/{$order->public_id}/pay")->assertForbidden();
        $this->get("/orders/{$order->public_id}/payment/return?transactionId=TRX12345")->assertForbidden();
        $this->get("/orders/{$order->public_id}/payment/cancel")->assertForbidden();
    }

    public function test_paying_sends_the_customer_to_the_gateway(): void
    {
        $order = Order::factory()->create();
        Http::fake([self::GATEWAY.'/payment/create' => Http::response(['status' => 1, 'payment_url' => self::GATEWAY.'/execute/abc'])]);

        $this->actingAs($order->user)->post("/orders/{$order->public_id}/pay")->assertRedirect(self::GATEWAY.'/execute/abc');

        Http::assertSent(fn (Request $r): bool => $r['amount'] === '550.00' && $r['metadata']['order_id'] === $order->public_id && $r->hasHeader('API-KEY', 'test-key'));
    }

    public function test_an_unexpected_payment_address_is_refused(): void
    {
        $order = Order::factory()->create();
        Http::fake([self::GATEWAY.'/payment/create' => Http::response(['status' => 1, 'payment_url' => 'https://evil.example/pay'])]);

        $this->actingAs($order->user)->post("/orders/{$order->public_id}/pay")->assertRedirect("/orders/{$order->public_id}")->assertSessionHas('error');
    }

    public function test_a_verified_webhook_marks_the_order_paid_exactly_once(): void
    {
        $order = Order::factory()->create();
        $this->gatewaySays($order);

        $this->post('/webhooks/mehmedpay', ['transactionId' => 'TRX12345', 'status' => 'completed'])->assertOk();
        $this->post('/webhooks/mehmedpay', ['transactionId' => 'TRX12345', 'status' => 'completed'])->assertOk();
        $this->actingAs($order->user)->get("/orders/{$order->public_id}/payment/return?transactionId=TRX12345&status=completed")->assertRedirect("/orders/{$order->public_id}")->assertSessionMissing('error');

        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
        $this->assertSame(1, Payment::count());
        Notification::assertSentToTimes($order->user, OrderPaid::class, 1);
    }

    public function test_a_forged_success_does_not_pay_the_order(): void
    {
        $order = Order::factory()->create();
        Http::fake([self::GATEWAY.'/payment/verify' => Http::response(['status' => 'ERROR', 'message' => 'failed'])]);

        $this->post('/webhooks/mehmedpay', ['transactionId' => 'FAKE9999', 'status' => 'completed', 'paymentAmount' => '550.00'])->assertOk();
        $this->actingAs($order->user)->get("/orders/{$order->public_id}/payment/return?transactionId=FAKE9999&status=completed")->assertSessionHas('error');

        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
        $this->assertSame(0, Payment::count());
    }

    public function test_a_smaller_amount_does_not_pay_the_order(): void
    {
        $order = Order::factory()->create();
        $this->gatewaySays($order, ['amount' => '10.00']);

        $this->post('/webhooks/mehmedpay', ['transactionId' => 'TRX12345'])->assertOk();

        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
        $this->assertDatabaseHas('payments', ['transaction_id' => 'TRX12345', 'status' => 'mismatch']);
    }

    public function test_one_transaction_cannot_pay_two_orders(): void
    {
        [$first, $second] = Order::factory()->count(2)->create();
        $this->gatewaySays($first);
        $this->post('/webhooks/mehmedpay', ['transactionId' => 'TRX12345'])->assertOk();

        $this->actingAs($second->user)->get("/orders/{$second->public_id}/payment/return?transactionId=TRX12345")->assertSessionHas('error');

        $this->assertSame(OrderStatus::Pending, $second->fresh()->status);
    }

    public function test_a_second_payment_for_a_paid_order_is_flagged(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Paid]);
        $this->gatewaySays($order);

        $this->post('/webhooks/mehmedpay', ['transactionId' => 'TRX12345'])->assertOk();

        $this->assertDatabaseHas('payments', ['transaction_id' => 'TRX12345', 'status' => 'duplicate']);
    }

    public function test_a_pending_payment_waits_and_then_completes(): void
    {
        $order = Order::factory()->create();
        Http::fake([self::GATEWAY.'/payment/verify' => Http::sequence()
            ->push(['amount' => '550.00', 'status' => 'PENDING', 'metadata' => json_encode(['order_id' => $order->public_id])])
            ->push(['amount' => '550.00', 'status' => 'COMPLETED', 'metadata' => json_encode(['order_id' => $order->public_id])])]);

        $this->post('/webhooks/mehmedpay', ['transactionId' => 'TRX12345'])->assertOk();
        $this->assertSame(OrderStatus::Reviewing, $order->fresh()->status);

        $this->post('/webhooks/mehmedpay', ['transactionId' => 'TRX12345'])->assertOk();
        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
        $this->assertSame(1, Payment::count());
    }

    public function test_a_gateway_outage_asks_for_a_retry(): void
    {
        Http::fake(fn () => throw new ConnectionException('down'));
        $this->post('/webhooks/mehmedpay', ['transactionId' => 'TRX12345'])->assertStatus(503);
    }
}
