<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Notifications\OrderPaid;
use App\Services\MehmedPay\MehmedPayClient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

/**
 * The only place where an order becomes paid. The browser redirect and the
 * webhook are both treated as hints: MehmedPay is always asked directly.
 * Running it twice for the same transaction changes nothing.
 */
final readonly class ConfirmPayment
{
    public function __construct(private MehmedPayClient $gateway) {}

    public function handle(string $transactionId): ?Order
    {
        $verified = $this->gateway->verify($transactionId);

        if ($verified === null || $verified->orderPublicId === null) {
            return null;
        }

        $becamePaid = false;

        $order = DB::transaction(function () use ($verified, &$becamePaid): ?Order {
            $order = Order::query()->where('public_id', $verified->orderPublicId)->lockForUpdate()->first();

            if ($order === null) {
                Log::warning('Payment for an unknown order.', ['transaction' => $verified->transactionId]);

                return null;
            }

            $payment = Payment::query()->firstOrNew([
                'provider' => 'mehmedpay',
                'transaction_id' => $verified->transactionId,
            ]);

            if ($payment->exists && ($payment->order_id !== $order->id || $payment->status !== PaymentStatus::Pending)) {
                return $order;
            }

            $status = match (true) {
                $verified->amountMinor !== $order->amount_minor => PaymentStatus::Mismatch,
                $verified->isPending() => PaymentStatus::Pending,
                $order->status->isSettled() => PaymentStatus::Duplicate,
                default => PaymentStatus::Completed,
            };

            $payment->fill([
                'order_id' => $order->id,
                'method' => $verified->method,
                'amount_minor' => $verified->amountMinor,
                'currency' => $order->currency,
                'status' => $status,
                'verified_at' => now(),
            ])->save();

            if ($status === PaymentStatus::Completed) {
                $order->update(['status' => OrderStatus::Paid, 'paid_at' => now()]);
                $becamePaid = true;
            } elseif ($status === PaymentStatus::Pending && $order->status === OrderStatus::Pending) {
                $order->update(['status' => OrderStatus::Reviewing]);
            } elseif ($status !== PaymentStatus::Pending) {
                Log::warning('Payment needs manual review.', [
                    'order' => $order->public_id,
                    'reason' => $status->value,
                ]);
            }

            return $order;
        });

        if ($becamePaid && $order !== null) {
            $order->user->notify(new OrderPaid($order));

            if ($email = setting('email')) {
                Notification::route('mail', $email)->notify(new OrderPaid($order, forStaff: true));
            }
        }

        return $order;
    }
}
