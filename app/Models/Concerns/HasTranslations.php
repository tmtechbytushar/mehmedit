<?php

declare(strict_types=1);

namespace App\Models\Concerns;

/** Reads JSON columns shaped as {"bn": ..., "en": ...}. */
trait HasTranslations
{
    public function t(string $field, ?string $locale = null): mixed
    {
        $value = $this->getAttribute($field);
        $value = is_array($value) ? $value : [];
        $current = $value[$locale ?? app()->getLocale()] ?? null;

        return filled($current) ? $current : ($value['bn'] ?? $value['en'] ?? '');
    }
}
