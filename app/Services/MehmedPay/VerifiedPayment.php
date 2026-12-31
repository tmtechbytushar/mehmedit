<?php

declare(strict_types=1);

namespace App\Services\MehmedPay;

/** What MehmedPay itself says about a transaction, after a server-to-server check. */
final readonly class VerifiedPayment
{
    public function __construct(
        public string $transactionId,
        public string $status,
        public int $amountMinor,
        public ?string $orderPublicId,
        public ?string $method,
    ) {}

    public function isCompleted(): bool
    {
        return $this->status === 'COMPLETED';
    }

    public function isPending(): bool
    {
        return $this->status === 'PENDING';
    }
}
