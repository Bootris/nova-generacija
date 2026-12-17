<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Concerns\AuthorWorkflow;
use App\Filament\Resources\Activities\ActivityResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;
use Filament\Resources\Pages\EditRecord;

class EditActivity extends EditRecord
{
    use AuthorWorkflow;

    protected static string $resource = ActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')
                ->label(fn () => $this->record->isLive() ? 'Pogledaj na sajtu' : 'Pregled')
                ->tooltip(fn () => $this->record->isLive() ? null : 'Kako će izgledati na sajtu, sa poslednjim sačuvanim izmenama (link važi 24 sata)')
                ->icon(Heroicon::OutlinedEye)
                ->color('gray')
                ->url(fn () => $this->record->adminViewUrl())
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
