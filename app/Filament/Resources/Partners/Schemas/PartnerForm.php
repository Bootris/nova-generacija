<?php

namespace App\Filament\Resources\Partners\Schemas;

use App\Filament\Support\Images;
use App\Models\Partner;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->label('Naziv')->required()->maxLength(255),
                Select::make('kind')->label('Vrsta')->options(Partner::KINDS)->default('organization')->required()->native(false),
                TextInput::make('url')->label('Sajt')->url(),
                TextInput::make('sort_order')->label('Redosled')->numeric()->default(0),
                Images::upload('logo', 'partners', 'Logo')->imageEditor(false)->helperText('PNG ili SVG sa providnom pozadinom izgleda najbolje.'),
                Toggle::make('visible')->label('Vidljiv na sajtu')->default(true),
            ]);
    }
}
