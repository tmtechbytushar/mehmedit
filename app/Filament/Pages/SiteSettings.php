<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Support\Fields;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/** @property-read Schema $form */
class SiteSettings extends Page
{
    private const array KEYS = ['portrait', 'whatsapp', 'email', 'address', 'store_url', 'channels', 'collaborations'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'সাইট সেটিংস';

    protected static ?string $title = 'সাইট সেটিংস';

    protected static ?int $navigationSort = 7;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(collect(self::KEYS)->mapWithKeys(fn (string $key): array => [$key => setting($key)])->all());
    }

    public function form(Schema $schema): Schema
    {
        $link = fn (string $name): TextInput => TextInput::make($name)->label('লিংক')->url()->regex('/^https:\/\//i')->maxLength(250);

        return $schema->statePath('data')->components([
            Section::make('হোম পেজের ছবি')->schema([
                Fields::image('portrait', 'আপনার ছবি', 'portrait')->helperText('লম্বালম্বি ছবি সবচেয়ে ভালো দেখায়, অন্তত ১২০০ পিক্সেল উঁচু।'),
            ]),
            Section::make('যোগাযোগ')->columns(2)->schema([
                TextInput::make('whatsapp')->label('WhatsApp নম্বর')->regex('/^\+?\d{10,15}$/')->placeholder('8801XXXXXXXXX')->helperText('দেশের কোডসহ, শুধু সংখ্যা।'),
                TextInput::make('email')->label('ইমেইল')->email()->maxLength(190)->helperText('এখানেই নতুন বার্তা ও পেমেন্টের খবর যাবে। সাইটেও দেখাবে।'),
                TextInput::make('address')->label('ব্যবসার ঠিকানা')->maxLength(190)->helperText('যেখানে কাস্টমার আসতে পারে, শুধু এমন ঠিকানা। Google Business Profile-এর সাথে হুবহু মিলিয়ে লিখুন। না থাকলে ফাঁকা রাখুন।'),
                $link('store_url')->label('Shop Now বাটনের লিংক')->required(),
            ]),
            Section::make('চ্যানেল ও পেজ')->schema([
                Repeater::make('channels')->hiddenLabel()->columns(3)->reorderable()->maxItems(10)->schema([
                    Select::make('type')->label('ধরন')->options(['youtube' => 'YouTube', 'facebook' => 'Facebook'])->required(),
                    TextInput::make('name')->label('নাম')->required()->maxLength(100),
                    $link('url'),
                ]),
            ]),
            Section::make('স্পনসরড কোলাবরেশন')->schema([
                Repeater::make('collaborations')->hiddenLabel()->columns(2)->reorderable()->maxItems(20)->schema([
                    TextInput::make('name')->label('কোম্পানি')->required()->maxLength(100),
                    $link('url'),
                ]),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])->livewireSubmitHandler('save')->footer([
                Actions::make([Action::make('save')->label('সেভ করুন')->submit('save')]),
            ]),
        ]);
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            if (in_array($key, self::KEYS, true)) {
                Setting::put($key, is_array($value) ? array_values($value) : $value);
            }
        }

        Notification::make()->title('সেভ হয়েছে')->success()->send();
    }
}
