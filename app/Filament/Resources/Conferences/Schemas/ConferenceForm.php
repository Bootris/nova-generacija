<?php

namespace App\Filament\Resources\Conferences\Schemas;

use App\Filament\Support\Bilingual;
use App\Filament\Support\Images;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ConferenceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Izdanje foruma')
                    ->columnSpan(2)
                    ->components([
                        Bilingual::tabs(fn (string $s, bool $primary) => [
                            TextInput::make("title{$s}")
                                ->label('Naziv / tema konferencije')
                                ->required($primary)
                                ->maxLength(255)
                                ->helperText($primary ? null : Bilingual::englishHint()),
                            Textarea::make("summary{$s}")
                                ->label('Kratak opis')
                                ->rows(3)
                                ->maxLength(500),
                            RichEditor::make("body{$s}")
                                ->label('Opis, zaključci, izveštaj')
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('forum/attachments'),
                        ]),
                    ]),

                Section::make('Kada i gde')
                    ->columnSpan(1)
                    ->components([
                        TextInput::make('edition')->label('Oznaka izdanja')->placeholder('npr. Forum 2027')->maxLength(100),
                        DateTimePicker::make('starts_at')->label('Početak')->required()->native(false)->seconds(false)->displayFormat('d.m.Y H:i'),
                        DateTimePicker::make('ends_at')->label('Kraj')->native(false)->seconds(false)->displayFormat('d.m.Y H:i')->after('starts_at'),
                        TextInput::make('venue')->label('Mesto održavanja')->maxLength(255),
                        TextInput::make('city')->label('Grad')->default('Niš')->maxLength(100),
                        TextInput::make('registration_url')->label('Link za prijavu učesnika')->url()
                            ->helperText('Prikazuje se samo dok konferencija nije održana.'),
                        TextInput::make('video_url')->label('Snimak (YouTube / Vimeo)')->url(),
                        Select::make('status')
                            ->label('Status')
                            ->options(['draft' => 'Nacrt', 'published' => 'Objavljeno'])
                            ->default('draft')
                            ->required()
                            ->native(false),
                    ]),

                Section::make('Program (agenda)')
                    ->columnSpanFull()
                    ->collapsible()
                    ->components([
                        Repeater::make('agenda')
                            ->hiddenLabel()
                            ->schema([
                                TextInput::make('time')->label('Vreme')->placeholder('10:00')->maxLength(20),
                                TextInput::make('title')->label('Tačka programa')->required(),
                                TextInput::make('title_en')->label('Tačka programa (EN)'),
                                TextInput::make('speaker')->label('Govornik / moderator'),
                            ])
                            ->columns(4)
                            ->reorderable()
                            ->addActionLabel('Dodaj tačku programa')
                            ->defaultItems(0),
                    ]),

                Section::make('Govornici')
                    ->columnSpanFull()
                    ->collapsible()
                    ->components([
                        Repeater::make('speakers')
                            ->hiddenLabel()
                            ->schema([
                                TextInput::make('name')->label('Ime i prezime')->required(),
                                TextInput::make('role')->label('Funkcija'),
                                TextInput::make('role_en')->label('Funkcija (EN)'),
                                Images::upload('photo', 'forum/speakers', 'Fotografija')->avatar(),
                            ])
                            ->columns(4)
                            ->reorderable()
                            ->addActionLabel('Dodaj govornika')
                            ->defaultItems(0),
                    ]),

                Section::make('Fotografije')
                    ->columnSpanFull()
                    ->columns(2)
                    ->components([
                        Images::upload('cover_image', 'forum', 'Naslovna fotografija'),
                        Images::alt(),
                        Images::gallery('gallery', 'forum/gallery')->columnSpanFull(),
                    ]),
            ]);
    }
}
