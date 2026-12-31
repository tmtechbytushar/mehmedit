<?php

declare(strict_types=1);

namespace App\Filament\Resources\Tools;

use App\Filament\Resources\Tools\Pages\ManageTools;
use App\Filament\Support\Fields;
use App\Models\Tool;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ToolResource extends Resource
{
    protected static ?string $model = Tool::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $modelLabel = 'টুল';

    protected static ?string $pluralModelLabel = 'আমার টুল';

    protected static ?int $navigationSort = 4;

    public static function getPages(): array
    {
        return ['index' => ManageTools::route('/')];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('url')->label('লিংক')->required()->url()->regex('/^https:\/\//i')->maxLength(190)
                ->unique('tools', 'url', ignoreRecord: true)->placeholder('https://sms.mehmedit.com'),
            Select::make('category')->label('ধরন')->options(self::categories())->required(),
            Fields::languages(fn (string $locale): array => [
                Fields::text('name', 'নাম', $locale, 100),
                Fields::area('tagline', 'এক লাইনে কাজ', $locale),
            ]),
            TextInput::make('sort')->label('ক্রম')->integer()->minValue(0)->maxValue(999)->default(0)->required(),
            Toggle::make('is_active')->label('সাইটে দেখাবে')->default(true)->inline(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('sort')->reorderable('sort')->columns([
            TextColumn::make('name.bn')->label('নাম')->description(fn (Tool $record): string => $record->host()),
            TextColumn::make('category')->label('ধরন')->formatStateUsing(fn (string $state): string => self::categories()[$state] ?? $state),
            ToggleColumn::make('is_active')->label('সাইটে দেখাবে'),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    /** @return array<string, string> */
    private static function categories(): array
    {
        return collect(Tool::CATEGORIES)->mapWithKeys(fn (string $key): array => [$key => (string) __("site.tools.groups.$key", locale: 'bn')])->all();
    }
}
