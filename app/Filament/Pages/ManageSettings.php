<?php

namespace App\Filament\Pages;

use App\Filament\Support\Bilingual;
use App\Filament\Support\Images;
use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * Everything that is "text the association changes rarely" lives here:
 * identity and logo, home hero and numbers, About texts, the join page,
 * contacts, newsletter/analytics and default SEO. Bilingual fields are
 * stored as `<key>` (Serbian) and `<key>_en` (English).
 */
class ManageSettings extends Page
{
    protected string $view = 'filament.pages.manage-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?int $navigationSort = 21;

    protected static ?string $navigationLabel = 'Podešavanja sajta';

    protected static ?string $title = 'Podešavanja sajta';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    /** Values a fresh install shows before anything is saved (the site reads the same fallbacks). */
    private const DEFAULTS = ['hero_layout' => 'split', 'hero_effect' => true];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(array_merge(self::DEFAULTS, Setting::allCached()));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Podešavanja')
                    ->columnSpanFull()
                    ->persistTabInQueryString()
                    ->tabs([
                        Tab::make('Identitet')
                            ->icon(Heroicon::OutlinedIdentification)
                            ->schema([
                                Section::make('Udruženje')
                                    ->columns(2)
                                    ->components([
                                        TextInput::make('site_name')->label('Naziv')->required(),
                                        TextInput::make('city')->label('Sedište'),
                                        TextInput::make('tagline')->label('Podnaslov (SR)')->helperText('Npr. „Udruženje mladih iz Niša“.'),
                                        TextInput::make('tagline_en')->label('Podnaslov (EN)'),
                                        TextInput::make('founded_year')->label('Godina osnivanja')->numeric(),
                                        TextInput::make('registered_on')->label('Datum registracije')->placeholder('1. februar 2023.'),
                                        TextInput::make('registration_number')->label('Matični broj'),
                                        TextInput::make('tax_id')->label('PIB'),
                                    ]),
                                Section::make('Logo')
                                    ->columns(3)
                                    ->description('Prazno = podrazumevani logo iz koda. Novi logo se ovde samo zameni.')
                                    ->components([
                                        Images::upload('logo', 'branding', 'Logo (u boji)')->imageEditor(false),
                                        Images::upload('logo_white', 'branding', 'Beli logo (za tamnu pozadinu)')->imageEditor(false),
                                        Images::upload('favicon', 'branding', 'Favicon (kvadrat, min. 192 px)')->imageEditor(false),
                                    ]),
                                Section::make('Boje')
                                    ->columns(2)
                                    ->description('Prazno = vrednosti iz config/site.php (plava iz logoa #022F70 i pastelno crvena #E8857F).')
                                    ->collapsed()
                                    ->components([
                                        ColorPicker::make('brand_blue')->label('Glavna plava (meni, naslovi, footer)'),
                                        ColorPicker::make('brand_accent')->label('Akcenat (dugme Pridruži se)'),
                                    ]),
                            ]),

                        Tab::make('Početna')
                            ->icon(Heroicon::OutlinedHome)
                            ->schema([
                                Section::make('Uvodna sekcija (hero)')
                                    ->components([
                                        Bilingual::tabs(fn (string $s, bool $primary) => [
                                            TextInput::make("hero_title{$s}")
                                                ->label('Glavna poruka (jedna rečenica o misiji)')
                                                ->required($primary)
                                                ->maxLength(140),
                                            Textarea::make("hero_subtitle{$s}")->label('Podnaslov')->rows(3)->maxLength(400),
                                        ]),
                                        Repeater::make('hero_messages')
                                            ->label('Poruke koje se smenjuju (opciono)')
                                            ->helperText('Glavna poruka se na svakih nekoliko sekundi smenjuje sa ovim porukama. Prazno = stoji samo glavna poruka.')
                                            ->schema([
                                                TextInput::make('text')->label('Poruka (SR)')->required()->maxLength(140),
                                                TextInput::make('text_en')->label('Poruka (EN)')->maxLength(140),
                                            ])
                                            ->columns(2)
                                            ->maxItems(4)
                                            ->reorderable()
                                            ->addActionLabel('Dodaj poruku')
                                            ->defaultItems(0),
                                    ]),
                                Section::make('Pozadina uvodne sekcije')
                                    ->description('Fotografija ili video iza glavne poruke. Tekst je uvek ispred.')
                                    ->columns(2)
                                    ->components([
                                        Images::upload('hero_image', 'branding', 'Fotografija')
                                            ->helperText('Široka fotografija, ljudi u akciji ili Niš. Prazno = podrazumevana fotografija. Uz video, fotografija se vidi dok se video učitava.'),
                                        Images::video('hero_video', 'branding', 'Video u pozadini (opciono)')
                                            ->helperText('Ako je dodat, prikazuje se umesto fotografije i vrti se u krug, bez zvuka. MP4 ili WebM, do ' . intdiv((int) config('site.video_max_kb'), 1024) . ' MB; najbolje 10–20 sekundi.'),
                                        Textarea::make('hero_image_alt')->label('Opis fotografije / videa')->rows(1)->columnSpanFull(),
                                        ToggleButtons::make('hero_layout')
                                            ->label('Raspored')
                                            ->options([
                                                'split' => 'Desni deo (tekst levo)',
                                                'full' => 'Preko cele širine (tekst preko videa)',
                                            ])
                                            ->inline()
                                            ->required(),
                                        Toggle::make('hero_effect')
                                            ->label('Futuristički efekat')
                                            ->helperText('Plava obrada boje, tanka svetleća mreža i lagano zumiranje preko fotografije ili videa.'),
                                    ]),
                                Section::make('Brojke')
                                    ->description('Prikazuju se ispod uvodne sekcije, samo ako su unete. Unosi samo stvarne brojke.')
                                    ->components([
                                        Repeater::make('stats')
                                            ->hiddenLabel()
                                            ->schema([
                                                TextInput::make('value')->label('Broj')->required()->maxLength(12)->placeholder('120+'),
                                                TextInput::make('label')->label('Opis (SR)')->required()->placeholder('članova i volontera'),
                                                TextInput::make('label_en')->label('Opis (EN)')->placeholder('members and volunteers'),
                                            ])
                                            ->columns(3)
                                            ->maxItems(4)
                                            ->reorderable()
                                            ->addActionLabel('Dodaj brojku')
                                            ->defaultItems(0),
                                    ]),
                            ]),

                        Tab::make('O nama')
                            ->icon(Heroicon::OutlinedUserGroup)
                            ->schema([
                                Section::make('Tekstovi stranice O nama')
                                    ->description('Prazan red između pasusa pravi novi pasus.')
                                    ->components([
                                        Bilingual::tabs(fn (string $s) => [
                                            Textarea::make("about_mission{$s}")->label('Misija (do 3 rečenice)')->rows(3),
                                            Textarea::make("about_history{$s}")->label('Ko smo i istorijat')->rows(8),
                                            Textarea::make("about_values{$s}")->label('Vrednosti (jedna vrednost po redu)')->rows(5)
                                                ->helperText('Npr. „Solidarnost: …“. Svaki red je jedna stavka.'),
                                            Textarea::make("about_nonpartisan{$s}")->label('Nepartijski stav')->rows(3),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('Pridruži se')
                            ->icon(Heroicon::OutlinedHandRaised)
                            ->schema([
                                Section::make('Stranica Pridruži se')
                                    ->components([
                                        Bilingual::tabs(fn (string $s) => [
                                            Textarea::make("join_intro{$s}")->label('Uvod: zašto se pridružiti')->rows(4),
                                            Textarea::make("join_ways{$s}")->label('Načini učešća (jedan po redu)')->rows(5),
                                            TextInput::make("join_response_time{$s}")->label('Kada odgovaramo')
                                                ->placeholder('Javljamo se u roku od 7 dana.'),
                                        ]),
                                        TextInput::make('join_notify_email')
                                            ->label('Prijave šalji na imejl')
                                            ->email()
                                            ->helperText('Ako je prazno, koristi se imejl udruženja.'),
                                    ]),
                            ]),

                        Tab::make('Kontakt i mreže')
                            ->icon(Heroicon::OutlinedPhone)
                            ->schema([
                                Section::make('Kontakt')
                                    ->columns(2)
                                    ->components([
                                        TextInput::make('email')->label('Imejl udruženja')->email(),
                                        TextInput::make('phone')->label('Telefon')->tel(),
                                        Textarea::make('address')->label('Adresa')->rows(2),
                                        TextInput::make('contact_notify_email')
                                            ->label('Poruke sa kontakt forme šalji na')
                                            ->email()
                                            ->helperText('Ako je prazno, koristi se imejl udruženja.'),
                                        TextInput::make('map_embed')
                                            ->label('Google Maps embed URL')
                                            ->url()
                                            ->helperText('Google Maps → Podeli → Ugradi mapu → kopiraj src adresu iz iframe-a.')
                                            ->columnSpanFull(),
                                    ]),
                                Section::make('Društvene mreže')
                                    ->columns(2)
                                    ->components([
                                        TextInput::make('instagram')->label('Instagram')->url(),
                                        TextInput::make('tiktok')->label('TikTok')->url(),
                                        TextInput::make('facebook')->label('Facebook')->url()
                                            ->helperText('Pravi link stranice udruženja (stari sajt je vodio na tuđu grupu).'),
                                        TextInput::make('youtube')->label('YouTube')->url(),
                                        TextInput::make('linkedin')->label('LinkedIn')->url(),
                                    ]),
                            ]),

                        Tab::make('Newsletter i analitika')
                            ->icon(Heroicon::OutlinedChartBar)
                            ->schema([
                                Section::make('Newsletter')
                                    ->components([
                                        Bilingual::tabs(fn (string $s) => [
                                            TextInput::make("newsletter_intro{$s}")->label('Poziv za prijavu')
                                                ->placeholder('Jednom mesečno: novi tekstovi, aktivnosti i pozivi.'),
                                        ]),
                                    ]),
                                Section::make('Analitika bez kolačića')
                                    ->columns(2)
                                    ->description('Plausible ili Umami ne koriste kolačiće, pa nije potreban pristanak posetioca.')
                                    ->components([
                                        Select::make('analytics_provider')
                                            ->label('Servis')
                                            ->options(['' => 'Isključeno', 'plausible' => 'Plausible', 'umami' => 'Umami'])
                                            ->native(false)
                                            ->live(),
                                        TextInput::make('analytics_script_url')
                                            ->label('Adresa skripte')
                                            ->url()
                                            ->placeholder('https://plausible.io/js/script.js')
                                            ->visible(fn (Get $get) => filled($get('analytics_provider'))),
                                        TextInput::make('analytics_site_id')
                                            ->label(fn (Get $get) => $get('analytics_provider') === 'umami' ? 'Website ID' : 'Domen sajta')
                                            ->placeholder('novageneracija.rs')
                                            ->visible(fn (Get $get) => filled($get('analytics_provider'))),
                                    ]),
                            ]),

                        Tab::make('SEO')
                            ->icon(Heroicon::OutlinedMagnifyingGlass)
                            ->schema([
                                Section::make('Podrazumevani meta podaci')
                                    ->components([
                                        Bilingual::tabs(fn (string $s) => [
                                            TextInput::make("seo_title{$s}")->label('Naslov sajta u pretraživačima')
                                                ->helperText('Ako je prazno: „Naziv — podnaslov“.'),
                                            Textarea::make("seo_description{$s}")->label('Opis sajta')->rows(3)->maxLength(300),
                                        ]),
                                        Images::upload('og_image', 'branding', 'Slika za deljenje na mrežama (1200×630)'),
                                    ]),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            Setting::set($key, $value);
        }

        Notification::make()
            ->title('Podešavanja sačuvana')
            ->success()
            ->send();
    }
}
