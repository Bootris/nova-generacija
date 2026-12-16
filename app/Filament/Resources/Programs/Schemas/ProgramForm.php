<?php

namespace App\Filament\Resources\Programs\Schemas;

use App\Filament\Support\Bilingual;
use App\Filament\Support\Images;
use App\Models\Program;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Opis programa')
                    ->columnSpan(2)
                    ->components([
                        Bilingual::tabs(fn (string $s, bool $primary) => [
                            TextInput::make("title{$s}")
                                ->label('Naziv oblasti')
                                ->required($primary)
                                ->maxLength(255)
                                ->helperText($primary ? null : Bilingual::englishHint()),
                            Textarea::make("summary{$s}")
                                ->label('Kratak opis (za karticu)')
                                ->rows(2)
                                ->maxLength(300),
                            Textarea::make("target_group{$s}")
                                ->label('Kome je namenjen (ciljna grupa)')
                                ->rows(2),
                            RichEditor::make("description{$s}")
                                ->label('Opis i primeri aktivnosti')
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('programs/attachments'),
                        ]),
                    ]),

                Section::make('Prikaz')
                    ->columnSpan(1)
                    ->components([
                        Select::make('icon')
                            ->label('Ikonica')
                            ->options(Program::ICONS)
                            ->default('spark')
                            ->native(false),
                        TextInput::make('sort_order')->label('Redosled')->numeric()->default(0),
                        Toggle::make('visible')->label('Vidljiv na sajtu')->default(true),
                        Toggle::make('show_on_home')->label('Prikaži na početnoj')->default(true)
                            ->helperText('Na početnoj se prikazuje do 6 programa.'),
                        Images::upload('image', 'programs', 'Fotografija'),
                        Images::alt(),
                    ]),

                Section::make('Galerija')
                    ->columnSpanFull()
                    ->components([
                        Images::gallery('gallery', 'programs/gallery'),
                    ]),
            ]);
    }
}
