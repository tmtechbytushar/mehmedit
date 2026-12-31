<?php

declare(strict_types=1);

namespace App\Filament\Resources\Services;

use App\Filament\Resources\Services\Pages\ManageServices;
use App\Filament\Support\Fields;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $modelLabel = 'সার্ভিস';

    protected static ?string $pluralModelLabel = 'সার্ভিস';

    protected static ?int $navigationSort = 3;

    public static function getPages(): array
    {
        return ['index' => ManageServices::route('/')];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Fields::slug('services'),
            TextInput::make('sort')->label('ক্রম')->integer()->minValue(0)->maxValue(1000)->default(0)->required(),
            Fields::languages(fn (string $locale): array => [
                Fields::text('name', 'নাম', $locale, 120),
                Fields::area('tagline', 'এক লাইনে', $locale),
                Fields::rich('body', 'বিস্তারিত', $locale),
                TagsInput::make("deliverables.$locale")->label('যা যা পাবেন')->reorderable()->placeholder('একটা লিখে Enter চাপুন'),
                Fields::rich('details', 'লম্বা লেখা (পেজের নিচের দিকে)', $locale)->required(false),
                Repeater::make("faq.$locale")->label('প্রশ্ন ও উত্তর')->reorderable()->maxItems(12)->defaultItems(0)->schema([
                    TextInput::make('q')->label('প্রশ্ন')->required()->maxLength(190),
                    Textarea::make('a')->label('উত্তর')->required()->maxLength(800)->rows(2),
                ]),
                Fields::text('seo_title', 'গুগলে দেখানোর টাইটেল', $locale, 70)->required(false),
                Fields::area('seo_description', 'গুগলে দেখানোর বর্ণনা', $locale)->required(false)->maxLength(158),
            ]),
            Toggle::make('is_active')->label('সাইটে দেখাবে')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('sort')->reorderable('sort')->columns([
            TextColumn::make('name.bn')->label('নাম'),
            TextColumn::make('slug')->label('URL'),
            TextColumn::make('packages_count')->label('প্যাকেজ')->counts('packages'),
            IconColumn::make('is_active')->label('সাইটে')->boolean(),
        ])->recordActions([EditAction::make()->modalWidth('5xl')]);
    }
}
