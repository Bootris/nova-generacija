<?php

namespace App\Filament\Resources\Programs\Tables;

use App\Models\Program;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('title')->label('Naziv')->searchable()->description(fn (Program $r) => $r->summary)->wrap(),
                TextColumn::make('activities_count')->label('Aktivnosti')->counts('activities'),
                ToggleColumn::make('visible')->label('Vidljiv'),
                ToggleColumn::make('show_on_home')->label('Na početnoj'),
                IconColumn::make('title_en')->label('EN')->state(fn (Program $r) => filled($r->title_en))->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
