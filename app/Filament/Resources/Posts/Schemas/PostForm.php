<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Support\Bilingual;
use App\Filament\Support\Images;
use App\Models\Post;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        $canPublish = fn (): bool => auth()->user()?->canPublish() ?? false;

        return $schema
            ->columns(3)
            ->components([
                Section::make('Tekst')
                    ->columnSpan(2)
                    ->components([
                        Bilingual::tabs(fn (string $s, bool $primary) => [
                            TextInput::make("title{$s}")
                                ->label('Naslov')
                                ->required($primary)
                                ->maxLength(255)
                                ->helperText($primary ? null : Bilingual::englishHint()),
                            Textarea::make("excerpt{$s}")
                                ->label('Kratak uvod')
                                ->rows(3)
                                ->maxLength(500)
                                ->helperText('Dve-tri rečenice za kartice, deljenje na mrežama i Google.'),
                            RichEditor::make("body{$s}")
                                ->label('Tekst')
                                ->required($primary)
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('posts/attachments')
                                ->extraInputAttributes(['style' => 'min-height: 24rem']),
                        ]),
                    ]),

                Section::make('Objavljivanje')
                    ->columnSpan(1)
                    ->components([
                        Select::make('status')
                            ->label('Status')
                            ->options(fn () => $canPublish()
                                ? Post::statusOptions()
                                : [Post::STATUS_DRAFT => 'Nacrt', Post::STATUS_REVIEW => 'Pošalji uredniku na odobrenje'])
                            ->default(Post::STATUS_DRAFT)
                            ->required()
                            ->native(false)
                            ->helperText(fn () => $canPublish()
                                ? 'Tekst je javan tek kad je „Objavljeno“ i prošao je datum objave.'
                                : 'Kad je tekst gotov, izaberi „Pošalji uredniku“. Urednik ga pregleda i objavljuje.'),
                        Textarea::make('editor_note')
                            ->label('Komentar urednika')
                            ->rows(3)
                            ->disabled(fn () => ! $canPublish())
                            ->dehydrated(fn () => $canPublish())
                            ->helperText('Šta autor treba da ispravi. Autor vidi komentar kad otvori tekst.')
                            ->visible(fn (?Post $record) => $canPublish() || filled($record?->editor_note)),
                        DateTimePicker::make('published_at')
                            ->label('Datum objave')
                            ->seconds(false)
                            ->native(false)
                            ->displayFormat('d.m.Y H:i')
                            ->visible($canPublish)
                            ->helperText('Prazno = trenutak objave. Datum u budućnosti = zakazano.'),
                        Select::make('category_id')
                            ->label('Kategorija')
                            ->relationship('category', 'name')
                            ->native(false)
                            ->helperText('Tekstovi iz kategorija „Analize“ i „Javne politike“ prikazuju se i na početnoj, u istoimenom odeljku.'),
                        Select::make('program_id')
                            ->label('Oblast rada (program)')
                            ->relationship('program', 'title')
                            ->native(false)
                            ->helperText('Tekst se prikazuje i na stranici tog programa.'),
                        TextInput::make('author_name')
                            ->label('Potpis autora')
                            ->maxLength(255)
                            ->helperText('Ime koje se prikazuje uz tekst. Prazno = ime iz naloga.'),
                        Toggle::make('show_on_home')
                            ->label('Istakni na početnoj')
                            ->visible($canPublish),
                    ]),

                Section::make('Fotografija, video i prilog')
                    ->columnSpan(1)
                    ->components([
                        Images::upload('featured_image', 'posts', 'Naslovna fotografija'),
                        Images::video('featured_video', 'posts/video'),
                        Images::alt(),
                        FileUpload::make('attachment')
                            ->label('PDF prilog (ceo dokument)')
                            ->disk('public')
                            ->directory('posts/pdf')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(20480)
                            ->downloadable()
                            ->helperText('Za analize i predloge politika: ceo dokument za preuzimanje.'),
                        TextInput::make('video_url')
                            ->label('YouTube / Vimeo snimak u tekstu')
                            ->helperText('Prikazuje se na početku teksta, sa zvukom i kontrolama.')
                            ->url(),
                    ]),

                Section::make('SEO (Google i mreže)')
                    ->columnSpan(2)
                    ->collapsed()
                    ->components([
                        Bilingual::tabs(fn (string $s) => [
                            TextInput::make("seo_title{$s}")
                                ->label('SEO naslov')
                                ->maxLength(255)
                                ->helperText('Prazno = naslov teksta.'),
                            Textarea::make("seo_description{$s}")
                                ->label('SEO opis')
                                ->rows(2)
                                ->maxLength(500)
                                ->helperText('Prazno = kratak uvod.'),
                        ]),
                    ]),
            ]);
    }
}
