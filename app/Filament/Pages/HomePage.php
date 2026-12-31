<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Support\HomeTexts;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/** @property-read Schema $form */
class HomePage extends Page
{
    private const array LANGUAGES = ['bn' => 'বাংলা', 'en' => 'English'];

    /** What a text is for, where the text itself does not say it. */
    private const array NAMES = [
        'title' => 'গুগলের শিরোনাম',
        'description' => 'গুগলের বিবরণ',
        'hero.lead' => 'অ্যানিমেশনের উপরের ছোট লেখা',
        'hero.cta' => 'যোগাযোগের বাটন',
        'hero.whatsapp' => 'WhatsApp লিংক',
        'demo.heading' => 'শিরোনাম',
        'services.intro' => 'ছোট বিবরণ',
        'services.heading' => 'সব সার্ভিসের লিংক',
        'tools.more' => 'টুলের বাটন',
        'statement' => 'বড় লেখা',
        'statement_link' => 'লিংকের লেখা',
        'work.heading' => 'কাজের শিরোনাম',
        'work.all' => 'সব কাজের লিংক',
        'blog.heading' => 'ব্লগের শিরোনাম',
        'blog.all' => 'সব লেখার লিংক',
        'collab.heading' => 'কোম্পানির শিরোনাম',
        'collab.note' => 'কোম্পানির নিচের লেখা',
        'channels.heading' => 'চ্যানেলের শিরোনাম',
        'closing.heading' => 'শিরোনাম',
        'closing.text' => 'বিবরণ',
        'footer' => 'ফুটারের লেখা',
    ];

    private const array NOTES = [
        'গুগলে যা দেখায়' => 'বিবরণটা এমন পেজেও যায়, যার নিজের বিবরণ নেই।',
        'সার্ভিসের অংশ' => 'সার্ভিসের নাম ও বিবরণ বদলাতে বাঁ পাশের মেনু থেকে সার্ভিস খুলুন।',
        'আপনার কথা ও কাজের নিয়ম' => 'কাজের নিয়মগুলো পরিচয় পেজেও দেখায়।',
        'কাজ, ব্লগ, কোম্পানি ও চ্যানেল' => 'কোম্পানি আর চ্যানেলের নাম সাইট সেটিংসে বদলানো যায়।',
        'মেনু' => 'সব পেজেই দেখায়।',
        'ফুটার' => 'সব পেজেই দেখায়।',
    ];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $navigationLabel = 'হোম পেজ';

    protected static ?string $title = 'হোম পেজের লেখা';

    protected static ?int $navigationSort = 2;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(HomeTexts::state());
    }

    public function getSubheading(): string
    {
        return 'কোনো ঘর ফাঁকা রেখে সেভ করলে সেখানে আগের আসল লেখাটা ফিরে আসে।';
    }

    /** @return array<Action> */
    protected function getHeaderActions(): array
    {
        return [Action::make('view')->label('হোম পেজ দেখুন')->color('gray')->url(route('bn.home'))->openUrlInNewTab()];
    }

    public function form(Schema $schema): Schema
    {
        $tabs = [];

        foreach (HomeTexts::FIELDS as $tab => $sections) {
            $tabs[] = Tab::make($tab)->schema(Arr::map($sections, fn (array $keys, string $heading): Section => $this->section($tab, $heading, $keys)));
        }

        return $schema->statePath('data')->components([
            Tabs::make('texts')->columnSpanFull()->tabs([...$tabs, Tab::make('প্রশ্ন ও উত্তর')->schema([$this->questions()])]),
        ]);
    }

    /** @param  list<string>  $keys */
    private function section(string $tab, string $heading, array $keys): Section
    {
        $fields = [];

        foreach ($keys as $key) {
            // The words inside the film are in the recording that phones play
            $inFilm = str_starts_with($key, 'stage.') && ! str_starts_with($key, 'stage.steps.');

            foreach (HomeTexts::leaves([$key]) as $leaf) {
                foreach (self::LANGUAGES as $locale => $language) {
                    $fields[] = $this->field($leaf, $locale, $language, $inFilm);
                }
            }
        }

        return Section::make($heading)->description(self::NOTES[$heading] ?? null)
            ->columns(2)->collapsible()->collapsed($tab !== 'মূল লেখা')->schema($fields);
    }

    private function field(string $key, string $locale, string $language, bool $inFilm): TextInput|Textarea
    {
        $original = (string) Arr::get(HomeTexts::original($locale), $key);
        $length = mb_strlen($original);
        $name = match (true) {
            isset(self::NAMES[$key]) => self::NAMES[$key],
            str_starts_with($key, 'hero.lines.') => 'বড় লাইন',
            str_starts_with($key, 'stage.steps.') => 'নিচের ছোট লেখা',
            $inFilm => 'ছবির ভেতরে: '.Str::limit($original, 40),
            default => Str::limit($original, 40),
        };
        $max = match (true) {
            $key === 'title' => 70,
            $key === 'description' => 170,
            // The film has only so much room for its words
            str_starts_with($key, 'hero.lines.') => 50,
            str_starts_with($key, 'stage.steps.') => max(40, $length),
            $inFilm => max($length + 6, (int) ceil($length * 1.4)),
            str_starts_with($key, 'nav.') => 20,
            default => $length > 60 ? 400 : 100,
        };

        $field = $length > 60
            ? Textarea::make("$locale.$key")->rows(4)
            : TextInput::make("$locale.$key");

        return $field->label("$name ($language)")->placeholder($original)->maxLength($max)
            ->helperText($inFilm && $locale === 'bn' ? 'বদলালে ফোনে ভিডিওর বদলে ভারী অ্যানিমেশন চলবে, নতুন ভিডিও রেকর্ড না করা পর্যন্ত।' : null);
    }

    private function questions(): Repeater
    {
        $fields = [];

        foreach (self::LANGUAGES as $locale => $language) {
            $fields[] = TextInput::make("q.$locale")->label("প্রশ্ন ($language)")->required()->maxLength(150);
        }

        foreach (self::LANGUAGES as $locale => $language) {
            $fields[] = Textarea::make("a.$locale")->label("উত্তর ($language)")->required()->maxLength(800)->rows(4);
        }

        return Repeater::make('faq')->hiddenLabel()->columns(2)->reorderable()->collapsible()->maxItems(12)
            ->addActionLabel('প্রশ্ন যোগ করুন')->itemLabel(fn (array $state): ?string => $state['q']['bn'] ?? null)
            ->helperText('গুগলও এই প্রশ্নগুলো পড়ে। সব মুছে সেভ করলে আগের আসল প্রশ্নগুলো ফিরে আসে।')
            ->schema($fields);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])->livewireSubmitHandler('save')->footer([
                Actions::make([Action::make('save')->label('সেভ করুন')->submit('save')])->sticky(),
            ]),
        ]);
    }

    public function save(): void
    {
        HomeTexts::save($this->form->getState());
        $this->form->fill(HomeTexts::state());

        Notification::make()->title('সেভ হয়েছে')->success()->send();
    }
}
