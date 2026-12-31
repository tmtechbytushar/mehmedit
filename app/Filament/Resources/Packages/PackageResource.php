<?php

declare(strict_types=1);

namespace App\Filament\Resources\Packages;

use App\Filament\Resources\Packages\Pages\ManagePackages;
use App\Filament\Support\Fields;
use App\Models\Package;
use App\Support\Money;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $modelLabel = 'প্যাকেজ ও দাম';

    protected static ?string $pluralModelLabel = 'প্যাকেজ ও দাম';

    protected static ?int $navigationSort = 4;

    public static function getPages(): array
    {
        return ['index' => ManagePackages::route('/')];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('service_id')->label('সার্ভিস')->required()
                ->relationship('service', 'slug')->getOptionLabelFromRecordUsing(fn ($record): string => $record->t('name', 'bn')),
            Fields::money('price_minor', 'দাম (টাকা)'),
            Fields::languages(fn (string $locale): array => [
                Fields::text('name', 'প্যাকেজের নাম', $locale, 120),
                TagsInput::make("features.$locale")->label('এতে যা আছে')->reorderable()->placeholder('একটা লিখে Enter চাপুন'),
            ]),
            TextInput::make('sort')->label('ক্রম')->integer()->minValue(0)->maxValue(1000)->default(0)->required(),
            Toggle::make('is_active')->label('সাইটে দেখাবে')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('sort')->modifyQueryUsing(fn ($query) => $query->with('service'))->columns([
            TextColumn::make('service.name.bn')->label('সার্ভিস'),
            TextColumn::make('name.bn')->label('প্যাকেজ'),
            TextColumn::make('price_minor')->label('দাম')->formatStateUsing(fn (int $state): string => Money::format($state)),
            IconColumn::make('is_active')->label('সাইটে')->boolean(),
        ])->recordActions([EditAction::make()->modalWidth('3xl'), DeleteAction::make()]);
    }
}
