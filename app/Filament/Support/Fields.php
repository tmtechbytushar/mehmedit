<?php

declare(strict_types=1);

namespace App\Filament\Support;

use App\Support\Money;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

/** Form pieces shared by every resource. */
final class Fields
{
    /** One tab per language. The callback receives the language key ("bn" or "en"). */
    public static function languages(callable $fields): Tabs
    {
        return Tabs::make('Language')->columnSpanFull()->tabs([
            Tab::make('বাংলা')->schema($fields('bn')),
            Tab::make('English')->schema($fields('en')),
        ]);
    }

    public static function text(string $name, string $label, string $locale, int $max = 190): TextInput
    {
        return TextInput::make("$name.$locale")->label($label)->required($locale === 'bn')->maxLength($max);
    }

    public static function area(string $name, string $label, string $locale): Textarea
    {
        return Textarea::make("$name.$locale")->label($label)->required($locale === 'bn')->maxLength(500)->rows(2);
    }

    public static function rich(string $name, string $label, string $locale): RichEditor
    {
        return RichEditor::make("$name.$locale")->label($label)->required($locale === 'bn')
            ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3', 'blockquote', 'bulletList', 'orderedList'], ['undo', 'redo']]);
    }

    public static function slug(string $table): TextInput
    {
        return TextInput::make('slug')->label('URL')->required()->maxLength(120)
            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->unique($table, 'slug', ignoreRecord: true)
            ->helperText('ছোট হাতের ইংরেজি অক্ষর, সংখ্যা আর হাইফেন। যেমন: facebook-ads');
    }

    /** Shown and typed in taka, stored as integer poisha. */
    public static function money(string $name, string $label): TextInput
    {
        return TextInput::make($name)->label($label)->required()->prefix('৳')
            ->regex('/^\d{1,7}(\.\d{1,2})?$/')
            ->rule(fn (): \Closure => function (string $attribute, mixed $value, \Closure $fail): void {
                if (is_numeric($value) && ($value < 1 || $value > 1000000)) {
                    $fail('দাম ১ থেকে ১০,০০,০০০ টাকার মধ্যে হতে হবে।');
                }
            })
            ->formatStateUsing(fn (?int $state): ?string => $state === null ? null : Money::toDecimal($state))
            ->dehydrateStateUsing(fn (string $state): int => Money::toMinor($state));
    }

    public static function image(string $name, string $label, string $directory): FileUpload
    {
        // SVG is left out on purpose: it can carry scripts.
        return FileUpload::make($name)->label($label)->disk('public')->directory($directory)->visibility('public')
            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096);
    }
}
