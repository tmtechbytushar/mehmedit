<?php

declare(strict_types=1);

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\ManagePosts;
use App\Filament\Support\Fields;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static ?string $modelLabel = 'ব্লগ';

    protected static ?string $pluralModelLabel = 'ব্লগ';

    protected static ?int $navigationSort = 6;

    public static function getPages(): array
    {
        return ['index' => ManagePosts::route('/')];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Fields::slug('posts'),
            DateTimePicker::make('published_at')->label('প্রকাশের সময়')->helperText('ফাঁকা রাখলে খসড়া থাকবে, সাইটে দেখা যাবে না।'),
            Fields::languages(fn (string $locale): array => [
                Fields::text('title', 'শিরোনাম', $locale),
                Fields::area('excerpt', 'সংক্ষেপে', $locale),
                Fields::rich('body', 'বিস্তারিত', $locale),
            ]),
            Fields::image('image', 'ছবি', 'posts'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            TextColumn::make('title.bn')->label('শিরোনাম')->wrap(),
            TextColumn::make('slug')->label('URL')->searchable(),
            TextColumn::make('published_at')->label('প্রকাশ')->dateTime('d M Y')->placeholder('খসড়া')->sortable(),
        ])->recordActions([EditAction::make()->modalWidth('5xl'), DeleteAction::make()]);
    }
}
