<?php

namespace App\Filament\Resources\Activities\Tables;

use App\Models\Activity;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('happened_on', 'desc')
            ->columns([
                ImageColumn::make('featured_image')->label('')->disk('public')->square(),
                TextColumn::make('title')
                    ->label('Naslov')
                    ->searchable(['title', 'title_en'])
                    ->wrap()
                    ->description(fn (Activity $r) => Activity::KINDS[$r->kind] ?? $r->kind),
                TextColumn::make('happened_on')->label('Datum')->date('d.m.Y')->sortable(),
                TextColumn::make('program.title')->label('Program')->badge()->color('gray')->placeholder('—'),
                TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state) => Activity::statusOptions()[$state] ?? $state)
                    ->badge()
                    ->color(fn (string $state) => Activity::statusColor($state)),
                IconColumn::make('title_en')->label('EN')->state(fn (Activity $r) => filled($r->title_en))->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(Activity::statusOptions()),
                SelectFilter::make('kind')->label('Vrsta')->options(Activity::KINDS),
                SelectFilter::make('program')->label('Program')->relationship('program', 'title'),
            ])
            ->recordActions([
                Action::make('preview')
                    ->label(fn (Activity $r) => $r->isLive() ? 'Pogledaj' : 'Pregled')
                    ->tooltip(fn (Activity $r) => $r->isLive() ? null : 'Kako će izgledati na sajtu (link važi 24 sata)')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->url(fn (Activity $r) => $r->adminViewUrl())
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
