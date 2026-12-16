<?php

namespace App\Filament\Resources\Activities\Schemas;

use App\Filament\Support\Bilingual;
use App\Filament\Support\Images;
use App\Models\Activity;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        $canPublish = fn (): bool => auth()->user()?->canPublish() ?? false;

        return $schema
            ->columns(3)
            ->components([
                Section::make('Izveštaj')
                    ->description('Kratko: šta se desilo, ko je učestvovao, šta je rezultat. Oko 150 reči.')
                    ->columnSpan(2)
                    ->components([
                        Bilingual::tabs(fn (string $s, bool $primary) => [
                            TextInput::make("title{$s}")
                                ->label('Naslov')
                                ->required($primary)
                                ->maxLength(255)
                                ->helperText($primary ? null : Bilingual::englishHint()),
                            RichEditor::make("body{$s}")
                                ->label('Tekst izveštaja')
                                ->required($primary)
                                ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'h3', 'blockquote', 'undo', 'redo']),
                        ]),
                    ]),

                Section::make('Podaci')
                    ->columnSpan(1)
                    ->components([
                        DatePicker::make('happened_on')
                            ->label('Datum')
                            ->required()
                            ->native(false)
                            ->displayFormat('d.m.Y')
                            ->default(now()),
                        Select::make('kind')
                            ->label('Vrsta')
                            ->options(Activity::KINDS)
                            ->default('workshop')
                            ->required()
                            ->native(false),
                        TextInput::make('location')->label('Mesto')->maxLength(255)->placeholder('npr. Niš, Dom omladine'),
                        Select::make('program_id')
                            ->label('Program')
                            ->relationship('program', 'title')
                            ->native(false),
                        Select::make('status')
                            ->label('Status')
                            ->options(fn () => $canPublish()
                                ? Activity::statusOptions()
                                : [Activity::STATUS_DRAFT => 'Nacrt', Activity::STATUS_REVIEW => 'Pošalji uredniku na odobrenje'])
                            ->default(Activity::STATUS_DRAFT)
                            ->required()
                            ->native(false),
                        Textarea::make('editor_note')
                            ->label('Komentar urednika')
                            ->rows(3)
                            ->disabled(fn () => ! $canPublish())
                            ->dehydrated(fn () => $canPublish())
                            ->visible(fn (?Activity $record) => $canPublish() || filled($record?->editor_note)),
                    ]),

                Section::make('Fotografije i video')
                    ->columnSpanFull()
                    ->columns(2)
                    ->components([
                        Images::upload('featured_image', 'activities', 'Glavna fotografija'),
                        Images::video('featured_video', 'activities/video'),
                        Images::alt()->columnSpanFull(),
                        Images::gallery('gallery', 'activities/gallery')->columnSpanFull(),
                    ]),
            ]);
    }
}
