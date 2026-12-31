<?php

declare(strict_types=1);

namespace App\Support;

use DateTimeInterface;
use Illuminate\Support\Carbon;

final class Digits
{
    private const array BANGLA = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

    public static function localize(string $value, ?string $locale = null): string
    {
        return ($locale ?? app()->getLocale()) === 'bn' ? strtr($value, self::BANGLA) : $value;
    }

    public static function date(DateTimeInterface $date): string
    {
        return self::localize(Carbon::instance($date)->locale(app()->getLocale())->translatedFormat('j F Y'));
    }
}
