<?php

namespace App\Filament\Resources\Campaigns\Schemas;

use App\Filament\Support\Bilingual;
use App\Filament\Support\Images;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class CampaignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Kampanja')
                    ->columnSpan(2)
                    ->components([
                        Bilingual::tabs(fn (string $s, bool $primary) => [
                            TextInput::make("title{$s}")
                                ->label('Naslov')
                                ->required($primary)
                                ->maxLength(255)
                                ->helperText($primary ? null : Bilingual::englishHint()),
                            Textarea::make("summary{$s}")->label('Kratak opis')->rows(2)->maxLength(500),
                            RichEditor::make("body{$s}")->label('Tekst'),
                        ]),
                    ]),

                Section::make('Podešavanja')
                    ->columnSpan(1)
                    ->components([
                        Select::make('status')
                            ->label('Status')
                            ->options(['draft' => 'Nacrt', 'published' => 'Objavljeno'])
                            ->default('draft')
                            ->required()
                            ->native(false),
                        Toggle::make('collect_signatures')
                            ->label('Prikupljaj potpise (peticija)')
                            ->live(),
                        Toggle::make('is_active')
                            ->label('Kampanja je aktivna')
                            ->default(true)
                            ->helperText('Isključi kad se kampanja završi: stranica ostaje u arhivi, forma se zatvara.'),
                        TextInput::make('signature_goal')
                            ->label('Cilj (broj potpisa)')
                            ->numeric()
                            ->minValue(1)
                            ->visible(fn (Get $get) => $get('collect_signatures')),
                        TextInput::make('sort_order')->label('Redosled')->numeric()->default(0),
                        Images::upload('image', 'campaigns', 'Fotografija'),
                        Images::video('video', 'campaigns/video'),
                        Images::alt(),
                    ]),
            ]);
    }
}
