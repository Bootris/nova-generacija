<?php

namespace App\Filament\Resources\MembershipApplications\Tables;

use App\Models\MembershipApplication;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MembershipApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('full_name')
                    ->label('Ime i prezime')
                    ->searchable()
                    ->weight(fn (MembershipApplication $r) => $r->read_at ? null : FontWeight::Bold)
                    ->description(fn (MembershipApplication $r) => "{$r->age} god." . ($r->city ? ", {$r->city}" : '') . ($r->isMinor() ? ' · maloletan' : '')),
                TextColumn::make('interests')
                    ->label('Želi da se bavi')
                    ->state(fn (MembershipApplication $r) => $r->interestLabels())
                    ->wrap(),
                TextColumn::make('email')->label('Imejl')->searchable()->toggleable(),
                TextColumn::make('phone')->label('Telefon')->toggleable(),
                SelectColumn::make('status')
                    ->label('Status')
                    ->options(MembershipApplication::STATUSES)
                    ->selectablePlaceholder(false),
                TextColumn::make('created_at')->label('Primljeno')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(MembershipApplication::STATUSES),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
