<?php

declare(strict_types=1);

namespace App\Filament\Resources\Projects;

use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Filament\Support\Fields;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $modelLabel = 'করা কাজ';

    protected static ?string $pluralModelLabel = 'করা কাজ';

    protected static ?int $navigationSort = 5;

    public static function getPages(): array
    {
        return ['index' => ManageProjects::route('/')];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Fields::slug('projects'),
            DateTimePicker::make('published_at')->label('প্রকাশের সময়')->helperText('ফাঁকা রাখলে খসড়া থাকবে, সাইটে দেখা যাবে না।'),
            Fields::languages(fn (string $locale): array => [
                Fields::text('title', 'শিরোনাম', $locale),
                Fields::area('summary', 'সংক্ষেপে', $locale),
                Fields::rich('body', 'বিস্তারিত', $locale),
            ]),
            Fields::image('image', 'ছবি', 'projects'),
            TextInput::make('url')->label('ওয়েবসাইটের লিংক')->url()->regex('/^https?:\/\//i')->maxLength(250),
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
