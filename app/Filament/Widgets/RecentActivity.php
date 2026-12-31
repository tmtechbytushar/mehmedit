<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\AdminActivity;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentActivity extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table->heading('অ্যাডমিনে যা যা বদলেছে')
            ->query(AdminActivity::query()->with('admin'))
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25])
            ->columns([
                TextColumn::make('created_at')->label('সময়')->dateTime('d M Y, h:i A'),
                TextColumn::make('admin.name')->label('কে'),
                TextColumn::make('action')->label('কী')->formatStateUsing(fn (string $state): string => ['created' => 'যোগ', 'updated' => 'বদল', 'deleted' => 'মুছেছে'][$state] ?? $state),
                TextColumn::make('subject_type')->label('কোথায়')->formatStateUsing(fn (AdminActivity $record): string => "$record->subject_type: $record->subject_id"),
                TextColumn::make('changes')->label('কোন ঘর')->badge(),
                TextColumn::make('ip')->label('IP'),
            ]);
    }
}
