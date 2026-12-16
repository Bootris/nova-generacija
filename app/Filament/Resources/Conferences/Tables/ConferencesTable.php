<?php

namespace App\Filament\Resources\Conferences\Tables;

use App\Models\Conference;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ConferencesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at', 'desc')
            ->columns([
                ImageColumn::make('cover_image')->label('')->disk('public')->square(),
                TextColumn::make('title')->label('Naziv')->searchable()->wrap()->description(fn (Conference $r) => $r->edition),
                TextColumn::make('starts_at')->label('Datum')->dateTime('d.m.Y H:i')->sortable()
                    ->description(fn (Conference $r) => $r->isUpcoming() ? 'Predstoji' : 'Održano'),
                TextColumn::make('venue')->label('Mesto')->placeholder('—'),
                TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state) => $state === 'published' ? 'Objavljeno' : 'Nacrt')
                    ->badge()
                    ->color(fn (string $state) => $state === 'published' ? 'success' : 'gray'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
