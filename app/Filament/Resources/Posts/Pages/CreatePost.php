<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Concerns\AuthorWorkflow;
use App\Filament\Resources\Posts\PostResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use AuthorWorkflow;

    protected static string $resource = PostResource::class;
}
