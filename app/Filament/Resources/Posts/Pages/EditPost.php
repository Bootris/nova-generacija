<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Concerns\AuthorWorkflow;
use App\Filament\Resources\Posts\PostResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;

class EditPost extends \Filament\Resources\Pages\EditRecord
{
    use AuthorWorkflow;

    protected static string $resource = PostResource::class;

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
