<?php

namespace App\Filament\Resources\TeamMembers\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use App\Models\TeamMember;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TeamMembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('photo')->label('')->disk('public')->circular(),
                TextColumn::make('name')->label('Ime')->searchable()->description(fn (TeamMember $r) => $r->role),
                TextColumn::make('group')->label('Grupa')->formatStateUsing(fn (string $state) => TeamMember::GROUPS[$state] ?? $state)->badge()->color('gray'),
                ToggleColumn::make('visible')->label('Vidljiv'),
            ])
            ->filters([
                SelectFilter::make('group')->label('Grupa')->options(TeamMember::GROUPS),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
