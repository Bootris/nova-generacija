<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Support\Bilingual;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->components([
                        TextInput::make('slug')
                            ->label('Adresa (slug)')
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->disabled(fn ($record) => $record && in_array($record->slug, config('site.pages'), true))
                            ->helperText('Prazno = iz naslova. Politika privatnosti i kolačića imaju stalnu adresu.'),
                        Bilingual::tabs(fn (string $s, bool $primary) => [
                            TextInput::make("title{$s}")
                                ->label('Naslov')
                                ->required($primary)
                                ->maxLength(255)
                                ->helperText($primary ? null : Bilingual::englishHint()),
                            RichEditor::make("body{$s}")->label('Tekst')->required($primary),
                        ]),
                    ]),
            ]);
    }
}
