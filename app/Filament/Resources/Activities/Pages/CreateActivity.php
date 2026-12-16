<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Concerns\AuthorWorkflow;
use App\Filament\Resources\Activities\ActivityResource;
use Filament\Resources\Pages\CreateRecord;

class CreateActivity extends CreateRecord
{
    use AuthorWorkflow;

    protected static string $resource = ActivityResource::class;
}
