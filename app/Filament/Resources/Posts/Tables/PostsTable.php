<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Models\Post;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['category', 'author']))
            ->defaultSort('updated_at', 'desc')
            ->columns([
                ImageColumn::make('featured_image')->label('')->disk('public')->square(),
                TextColumn::make('title')
                    ->label('Naslov')
                    ->searchable(['title', 'title_en'])
                    ->sortable()
                    ->wrap()
                    ->description(fn (Post $r): ?string => $r->category?->name),
                TextColumn::make('author_display')
                    ->label('Autor')
                    ->state(fn (Post $r) => $r->author_display)
                    ->placeholder('—'),
                TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state) => Post::statusOptions()[$state] ?? $state)
                    ->badge()
                    ->color(fn (string $state) => Post::statusColor($state)),
                IconColumn::make('title_en')
                    ->label('EN')
                    ->tooltip('Engleski prevod')
                    ->state(fn (Post $r) => filled($r->title_en))
                    ->boolean(),
                TextColumn::make('published_at')->label('Objavljeno')->dateTime('d.m.Y')->sortable()->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(Post::statusOptions()),
                SelectFilter::make('program')->label('Program')->relationship('program', 'title'),
                SelectFilter::make('category')->label('Kategorija')->relationship('category', 'name'),
            ])
            ->recordActions([
                Action::make('preview')
                    ->label(fn (Post $r) => $r->isLive() ? 'Pogledaj' : 'Pregled')
                    ->tooltip(fn (Post $r) => $r->isLive() ? null : 'Kako će izgledati na sajtu (link važi 24 sata)')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->url(fn (Post $r) => $r->adminViewUrl())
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
