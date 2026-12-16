<?php

namespace App\Filament\Resources\NewsletterSubscribers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class NewsletterSubscribersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('email')->label('Imejl')->searchable(),
                TextColumn::make('locale')->label('Jezik')->formatStateUsing(fn (string $state) => strtoupper($state)),
                TextColumn::make('created_at')->label('Prijavljen')->dateTime('d.m.Y')->sortable(),
                TextColumn::make('unsubscribed_at')->label('Odjavljen')->dateTime('d.m.Y')->placeholder('—'),
            ])
            ->filters([
                TernaryFilter::make('active')
                    ->label('Aktivni')
                    ->nullable()
                    ->queries(
                        true: fn ($query) => $query->whereNull('unsubscribed_at'),
                        false: fn ($query) => $query->whereNotNull('unsubscribed_at'),
                    ),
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
