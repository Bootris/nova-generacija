<?php

namespace App\Filament\Resources\MediaMentions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MediaMentionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')->label('Naslov teksta')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('outlet')->label('Medij')->required()->maxLength(255)->placeholder('npr. Južne vesti'),
                DatePicker::make('published_on')->label('Datum')->required()->native(false)->displayFormat('d.m.Y')->default(now()),
                TextInput::make('url')->label('Link')->url()->required()->columnSpanFull(),
                Select::make('language')->label('Jezik teksta')->options(['sr' => 'Srpski', 'en' => 'Engleski'])->default('sr')->native(false),
                Toggle::make('show_on_home')->label('Prikaži na početnoj')->default(true),
            ]);
    }
}
