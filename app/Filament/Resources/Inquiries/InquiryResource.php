<?php

declare(strict_types=1);

namespace App\Filament\Resources\Inquiries;

use App\Enums\InquiryStatus;
use App\Filament\Resources\Inquiries\Pages\ManageInquiries;
use App\Models\Inquiry;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $modelLabel = 'বার্তা';

    protected static ?string $pluralModelLabel = 'বার্তা';

    protected static ?int $navigationSort = 2;

    public static function getPages(): array
    {
        return ['index' => ManageInquiries::route('/')];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Inquiry::query()->where('status', InquiryStatus::New)->count() ?: null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('status')->label('অবস্থা')->options(InquiryStatus::class)->required(),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('name')->label('নাম'),
            TextEntry::make('contact')->label('যোগাযোগ')->copyable(),
            TextEntry::make('service.name.bn')->label('সার্ভিস')->placeholder('ঠিক করেননি'),
            TextEntry::make('status')->label('অবস্থা')->badge(),
            TextEntry::make('message')->label('বার্তা')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->modifyQueryUsing(fn ($query) => $query->with('service'))->columns([
            TextColumn::make('created_at')->label('তারিখ')->dateTime('d M Y, h:i A')->sortable(),
            TextColumn::make('name')->label('নাম')->searchable(),
            TextColumn::make('contact')->label('যোগাযোগ')->copyable()->searchable(),
            TextColumn::make('service.name.bn')->label('সার্ভিস'),
            TextColumn::make('message')->label('বার্তা')->limit(60),
            TextColumn::make('status')->label('অবস্থা')->badge(),
        ])->filters([
            SelectFilter::make('status')->label('অবস্থা')->options(InquiryStatus::class),
        ])->recordActions([ViewAction::make(), EditAction::make()->label('অবস্থা বদলান'), DeleteAction::make()]);
    }
}
