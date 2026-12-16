<?php

namespace App\Filament\Resources\Pages\Tables;

use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Naslov')->searchable(),
                TextColumn::make('slug')->label('Adresa')->color('gray'),
                IconColumn::make('title_en')->label('EN')->state(fn (Page $r) => filled($r->title_en))->boolean(),
                TextColumn::make('updated_at')->label('Izmenjeno')->dateTime('d.m.Y'),
            ])
            ->recordActions([
                Action::make('preview')->label('Pogledaj')->icon(Heroicon::OutlinedEye)->color('gray')
                    ->url(fn (Page $r) => $r->url('sr'))->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make()->hidden(fn (Page $r) => in_array($r->slug, config('site.pages'), true)),
            ]);
    }
}
