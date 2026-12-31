<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Setting;
use App\Notifications\InquiryReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class InquiryTest extends TestCase
{
    use RefreshDatabase;

    /** @param array<string, mixed> $overrides */
    private function payload(array $overrides = []): array
    {
        return [...['name' => 'নুসরাত', 'contact' => '01700000000', 'message' => 'আমার দোকানের জন্য বিজ্ঞাপন লাগবে।', 'opened_at' => Crypt::encryptString((string) now()->subMinute()->timestamp)], ...$overrides];
    }

    public function test_a_message_is_saved_and_the_owner_is_told(): void
    {
        Notification::fake();
        Setting::put('email', 'owner@example.com');

        $this->post('/contact', $this->payload())->assertRedirect()->assertSessionHas('status');

        $this->assertDatabaseHas('inquiries', ['name' => 'নুসরাত', 'status' => 'new']);
        Notification::assertSentOnDemand(InquiryReceived::class);
    }

    public function test_bots_are_dropped_silently(): void
    {
        $this->post('/contact', $this->payload(['website' => 'spam.example']))->assertSessionHas('status');
        $this->post('/contact', $this->payload(['opened_at' => Crypt::encryptString((string) now()->timestamp)]))->assertSessionHas('status');
        $this->post('/contact', $this->payload(['opened_at' => 'forged']))->assertSessionHas('status');

        $this->assertSame(0, Inquiry::count());
    }

    public function test_invalid_input_is_refused(): void
    {
        $this->post('/contact', ['contact' => 'not-a-contact', 'service_id' => 999, 'message' => 'hi'])
            ->assertSessionHasErrors(['name', 'contact', 'service_id', 'message']);
    }

    public function test_repeated_messages_are_rate_limited(): void
    {
        foreach (range(1, 3) as $i) {
            $this->post('/contact', $this->payload())->assertRedirect();
        }

        $this->post('/contact', $this->payload())->assertTooManyRequests();
    }
}
