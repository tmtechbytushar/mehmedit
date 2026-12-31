<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PaymentStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Completed = 'completed';
    /** The amount received is not the order total: needs a person. */
    case Mismatch = 'mismatch';
    /** The order was already paid by another transaction: needs a refund decision. */
    case Duplicate = 'duplicate';

    public function getLabel(): string
    {
        return __('site.payment_status.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Completed => 'success',
            self::Mismatch, self::Duplicate => 'danger',
        };
    }
}
