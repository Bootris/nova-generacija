<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Resources\Activities\ActivityResource;
use App\Models\Activity;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListActivities extends ListRecords
{
    protected static string $resource = ActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Novi izveštaj'),
        ];
    }

    public function getTabs(): array
    {
        if (! auth()->user()?->canPublish()) {
            return [];
        }

        return [
            'all' => Tab::make('Sve'),
            'review' => Tab::make('Čeka odobrenje')
                ->badge(fn () => Activity::awaitingReview()->count() ?: null)
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', Activity::STATUS_REVIEW)),
        ];
    }
}
