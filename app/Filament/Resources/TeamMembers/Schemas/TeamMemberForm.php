<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use App\Filament\Support\Images;
use App\Models\TeamMember;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->label('Ime i prezime')->required()->maxLength(255),
                Select::make('group')->label('Grupa')->options(TeamMember::GROUPS)->default('team')->required()->native(false),
                TextInput::make('role')->label('Uloga')->required()->maxLength(255)->placeholder('npr. Predsednik udruženja'),
                TextInput::make('role_en')->label('Uloga (EN)')->maxLength(255),
                Textarea::make('bio')->label('Jedna rečenica o sebi')->rows(2)->maxLength(300),
                Textarea::make('bio_en')->label('Jedna rečenica o sebi (EN)')->rows(2)->maxLength(300),
                TextInput::make('email')->label('Imejl (javno)')->email(),
                TextInput::make('sort_order')->label('Redosled')->numeric()->default(0),
                Images::upload('photo', 'team', 'Fotografija')->avatar()->imageEditorAspectRatios(['1:1']),
                Toggle::make('visible')->label('Vidljiv na sajtu')->default(true),
            ]);
    }
}
