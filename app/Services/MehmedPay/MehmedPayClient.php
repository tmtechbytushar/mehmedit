<?php

declare(strict_types=1);

namespace App\Services\MehmedPay;

use App\Models\Order;
use App\Support\Money;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

/** Docs: https://mehmedpay.online/developers/docs */
final readonly class MehmedPayClient
{
    public function __construct(private ?string $apiKey, private string $baseUrl) {}

    public function isConfigured(): bool
    {
        return filled($this->apiKey);
    }

    /** Creates a payment and returns the hosted payment page address. */
    public function createPayment(Order $order): string
    {
        if (! $this->isConfigured()) {
            throw new PaymentUnavailable('MehmedPay API key is not set.');
        }

        try {
            $response = $this->http()->post('/payment/create', [
                'amount' => Money::toDecimal($order->amount_minor),
                'cus_name' => $order->user->name,
                'cus_email' => $order->user->email,
                'success_url' => route('payments.return', $order),
                'cancel_url' => route('payments.cancel', $order),
                'webhook_url' => route('webhooks.mehmedpay'),
                'metadata' => ['order_id' => $order->public_id],
            ]);
        } catch (ConnectionException) {
            throw new PaymentUnavailable('MehmedPay could not be reached.');
        }

        $url = $response->json('payment_url');

        if ((int) $response->json('status') !== 1 || ! is_string($url) || ! $this->isTrustedUrl($url)) {
            Log::error('MehmedPay refused to create a payment.', [
                'order' => $order->public_id,
                'http_status' => $response->status(),
            ]);

            throw new PaymentUnavailable('MehmedPay refused the request.');
        }

        return $url;
    }

    /** Null means the gateway does not confirm this transaction. */
    public function verify(string $transactionId): ?VerifiedPayment
    {
        if (! $this->isConfigured() || preg_match('/^[A-Za-z0-9_-]{4,100}$/', $transactionId) !== 1) {
            return null;
        }

        try {
            $data = $this->http()
                ->retry(2, 300, throw: false)
                ->post('/payment/verify', ['transaction_id' => $transactionId])
                ->json();
        } catch (ConnectionException) {
            throw new PaymentUnavailable('MehmedPay could not be reached.');
        }

        if (! is_array($data) || ! in_array($data['status'] ?? null, ['COMPLETED', 'PENDING'], true)) {
            return null;
        }

        $metadata = $data['metadata'] ?? null;
        $metadata = is_string($metadata) ? json_decode($metadata, true) : $metadata;
        $orderId = is_array($metadata) ? ($metadata['order_id'] ?? null) : null;

        try {
            $amount = Money::toMinor((string) ($data['amount'] ?? ''));
        } catch (InvalidArgumentException) {
            return null;
        }

        return new VerifiedPayment(
            transactionId: $transactionId,
            status: $data['status'],
            amountMinor: $amount,
            orderPublicId: is_string($orderId) ? $orderId : null,
            method: is_string($data['payment_method'] ?? null) ? mb_substr($data['payment_method'], 0, 50) : null,
        );
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->withHeaders(['API-KEY' => (string) $this->apiKey])
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(20);
    }

    /** The customer is only ever sent to the gateway's own host over HTTPS. */
    private function isTrustedUrl(string $url): bool
    {
        return parse_url($url, PHP_URL_SCHEME) === 'https'
            && parse_url($url, PHP_URL_HOST) === parse_url($this->baseUrl, PHP_URL_HOST);
    }
}
