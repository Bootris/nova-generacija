<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->label('Naziv')->required()->maxLength(255),
                TextInput::make('name_en')->label('Naziv (EN)')->maxLength(255),
            ]);
    }
}
