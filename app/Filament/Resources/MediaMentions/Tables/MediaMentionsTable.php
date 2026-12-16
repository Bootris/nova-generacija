<?php

namespace App\Filament\Resources\MediaMentions\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class MediaMentionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('published_on', 'desc')
            ->columns([
                TextColumn::make('title')->label('Naslov')->searchable()->wrap()->url(fn ($record) => $record->url)->openUrlInNewTab(),
                TextColumn::make('outlet')->label('Medij')->searchable(),
                TextColumn::make('published_on')->label('Datum')->date('d.m.Y')->sortable(),
                ToggleColumn::make('show_on_home')->label('Na početnoj'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
