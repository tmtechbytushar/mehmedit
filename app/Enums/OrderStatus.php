<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrderStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Reviewing = 'reviewing';
    case Paid = 'paid';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return __('site.order_status.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'gray',
            self::Reviewing => 'warning',
            self::Paid, self::Completed => 'success',
            self::InProgress => 'info',
            self::Cancelled => 'danger',
        };
    }

    /** Money has arrived for this order. */
    public function isSettled(): bool
    {
        return in_array($this, [self::Paid, self::InProgress, self::Completed], true);
    }
}
