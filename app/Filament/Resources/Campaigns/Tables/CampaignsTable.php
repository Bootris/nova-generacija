<?php

namespace App\Filament\Resources\Campaigns\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class CampaignsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Naslov')->searchable()->wrap(),
                IconColumn::make('collect_signatures')->label('Peticija')->boolean(),
                TextColumn::make('signatures_count')->label('Potpisa')->counts('signatures'),
                ToggleColumn::make('is_active')->label('Aktivna'),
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
