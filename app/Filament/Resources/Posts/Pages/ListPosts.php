<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListPosts extends ListRecords
{
    protected static string $resource = PostResource::class;

    protected static ?string $title = 'Tekstovi';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Novi tekst'),
        ];
    }

    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make('Svi')];

        // Analyses and policy papers are blog categories; the rest is the plain blog.
        $tabs['publications'] = Tab::make('Analize i javne politike')
            ->modifyQueryUsing(fn (Builder $query) => $query->publications());
        $tabs['blog'] = Tab::make('Ostali tekstovi')
            ->modifyQueryUsing(fn (Builder $query) => $query->publications(false));

        if (auth()->user()?->canPublish()) {
            $tabs['review'] = Tab::make('Čeka odobrenje')
                ->badge(fn () => Post::awaitingReview()->count() ?: null)
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', Post::STATUS_REVIEW));
        }

        return $tabs;
    }
}
