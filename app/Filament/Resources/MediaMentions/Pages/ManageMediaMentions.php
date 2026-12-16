<?php

namespace App\Filament\Resources\MediaMentions\Pages;

use App\Filament\Resources\MediaMentions\MediaMentionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageMediaMentions extends ManageRecords
{
    protected static string $resource = MediaMentionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
