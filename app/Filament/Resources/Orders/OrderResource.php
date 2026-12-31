<?php

declare(strict_types=1);

namespace App\Filament\Resources\Orders;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\Pages\ManageOrders;
use App\Filament\Support\Fields;
use App\Models\Order;
use App\Support\Money;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $modelLabel = 'অর্ডার';

    protected static ?string $pluralModelLabel = 'অর্ডার';

    protected static ?int $navigationSort = 1;

    public static function getPages(): array
    {
        return ['index' => ManageOrders::route('/')];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Order::query()->where('status', OrderStatus::Paid)->count() ?: null;
    }

    public static function form(Schema $schema): Schema
    {
        $isNew = fn (string $operation): bool => $operation === 'create';

        return $schema->components([
            // A quoted price: the customer sees this order in their account and pays it there.
            Select::make('user_id')->label('কাস্টমার')->relationship('user', 'email')->searchable()->required()->visible($isNew),
            Select::make('service_id')->label('সার্ভিস')->visible($isNew)
                ->relationship('service', 'slug')->getOptionLabelFromRecordUsing(fn ($record): string => $record->t('name', 'bn')),
            TextInput::make('title')->label('কাজের নাম')->required()->maxLength(190)->visible($isNew),
            Fields::money('amount_minor', 'দাম (টাকা)')->visible($isNew),
            Textarea::make('note')->label('নোট (কাস্টমার দেখবে)')->maxLength(2000)->visible($isNew)->columnSpanFull(),
            Select::make('status')->label('অবস্থা')->options(OrderStatus::class)->required()->hidden($isNew),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('title')->label('কাজ'),
            TextEntry::make('amount_minor')->label('মোট')->formatStateUsing(fn (int $state): string => Money::format($state)),
            TextEntry::make('user.name')->label('কাস্টমার'),
            TextEntry::make('user.email')->label('ইমেইল')->copyable(),
            TextEntry::make('contact_phone')->label('ফোন')->copyable()->placeholder('নেই'),
            TextEntry::make('status')->label('অবস্থা')->badge(),
            TextEntry::make('note')->label('নোট')->placeholder('নেই')->columnSpanFull(),
            RepeatableEntry::make('payments')->label('পেমেন্ট')->columnSpanFull()->columns(4)->schema([
                TextEntry::make('transaction_id')->label('ট্রানজ্যাকশন')->copyable(),
                TextEntry::make('method')->label('মাধ্যম'),
                TextEntry::make('amount_minor')->label('পরিমাণ')->formatStateUsing(fn (int $state): string => Money::format($state)),
                TextEntry::make('status')->label('অবস্থা')->badge(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->modifyQueryUsing(fn ($query) => $query->with('user'))->columns([
            TextColumn::make('created_at')->label('তারিখ')->dateTime('d M Y, h:i A')->sortable(),
            TextColumn::make('title')->label('কাজ')->searchable()->wrap(),
            TextColumn::make('user.name')->label('কাস্টমার')->searchable(),
            TextColumn::make('contact_phone')->label('ফোন')->searchable(),
            TextColumn::make('amount_minor')->label('মোট')->formatStateUsing(fn (int $state): string => Money::format($state)),
            TextColumn::make('status')->label('অবস্থা')->badge(),
        ])->filters([
            SelectFilter::make('status')->label('অবস্থা')->options(OrderStatus::class),
        ])->recordActions([ViewAction::make(), EditAction::make()->label('অবস্থা বদলান')]);
    }
}
