<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Translation\FileLoader;

/** Reads the language files and puts the words changed in the admin panel over them. */
final class SiteTextLoader extends FileLoader
{
    /** @return array<string, mixed> */
    public function load($locale, $group, $namespace = null): array
    {
        $lines = parent::load($locale, $group, $namespace);

        return $group === 'site' && in_array($namespace, [null, '*'], true) && $lines !== []
            ? HomeTexts::apply($lines, $locale)
            : $lines;
    }
}
