<?php

declare(strict_types=1);

namespace App\Support;

use InvalidArgumentException;

/** Converts between decimal strings and integer minor units without floats. */
final class Money
{
    public static function toMinor(string|int $amount): int
    {
        $amount = strtr(trim((string) $amount), [',' => '']);

        if (preg_match('/^(\d{1,12})(?:\.(\d{1,2})0*)?$/', $amount, $m) !== 1) {
            throw new InvalidArgumentException('Invalid money amount.');
        }

        return (int) $m[1] * 100 + (int) str_pad($m[2] ?? '', 2, '0');
    }

    public static function toDecimal(int $minor): string
    {
        return intdiv($minor, 100).'.'.str_pad((string) ($minor % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function format(int $minor, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        [$whole, $fraction] = explode('.', self::toDecimal($minor));

        // South Asian grouping: 1,00,000
        if (strlen($whole) > 3) {
            $head = preg_replace('/\B(?=(\d{2})+$)/', ',', substr($whole, 0, -3));
            $whole = $head.','.substr($whole, -3);
        }

        return '৳'.Digits::localize($whole.($fraction === '00' ? '' : '.'.$fraction), $locale);
    }
}
