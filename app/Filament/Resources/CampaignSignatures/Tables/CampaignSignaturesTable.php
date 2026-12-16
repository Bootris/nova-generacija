<?php

namespace App\Filament\Resources\CampaignSignatures\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CampaignSignaturesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('full_name')->label('Ime i prezime')->searchable(['first_name', 'last_name']),
                TextColumn::make('city')->label('Grad')->placeholder('—'),
                TextColumn::make('email')->label('Imejl')->searchable(),
                TextColumn::make('phone')->label('Telefon')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('reason')->label('Potpisujem zato što…')->limit(60)->tooltip(fn ($record) => $record->reason)->placeholder('—'),
                TextColumn::make('campaign.title')->label('Kampanja')->toggleable(),
                TextColumn::make('created_at')->label('Potpisano')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('campaign')->label('Kampanja')->relationship('campaign', 'title'),
            ])
            ->recordActions([
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
