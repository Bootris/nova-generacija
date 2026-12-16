<?php

namespace App\Filament\Resources\Partners\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use App\Models\Partner;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PartnersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('logo')->label('')->disk('public'),
                TextColumn::make('name')->label('Naziv')->searchable(),
                TextColumn::make('kind')->label('Vrsta')->formatStateUsing(fn (string $state) => Partner::KINDS[$state] ?? $state)->badge()->color('gray'),
                ToggleColumn::make('visible')->label('Vidljiv'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
