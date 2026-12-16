<?php

namespace App\Filament\Resources\Photos\Schemas;

use App\Filament\Support\Images;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PhotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Images::upload('image', 'photos')->required()->columnSpanFull(),
                TextInput::make('alt')->label('Opis fotografije')->required()->maxLength(255)
                    ->helperText('Šta je na slici. Čitaju ga čitači ekrana i Google.'),
                TextInput::make('alt_en')->label('Opis fotografije (EN)')->maxLength(255),
                TextInput::make('sort_order')->label('Redosled')->numeric()->default(0),
                Toggle::make('visible')->label('Prikaži na sajtu')->default(true),
            ]);
    }
}
