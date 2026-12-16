<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Page;
use App\Models\Photo;
use App\Models\Program;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Bootstraps a fresh site with the association's real content (texts from the
 * old novageneracija.rs, see docs/CONTENT.md): settings, the eight programs,
 * blog categories, the petition campaign, legal pages and the photo strip.
 * Idempotent — re-seeding never overwrites what was edited in the admin.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('site.admin');

        User::firstOrCreate(
            ['email' => $admin['email']],
            [
                'name' => $admin['name'],
                'password' => $admin['password'],   // hashed via User cast
                'role' => User::ROLE_ADMIN,
            ],
        );

        foreach (config('site.categories', []) as $name => $nameEn) {
            Category::firstOrCreate(['name' => $name], ['name_en' => $nameEn]);
        }

        $this->settings();
        $this->programs();
        $this->campaign();
        $this->pages();
        $this->photos();

        if (config('site.seed_demo')) {
            $this->call(DemoContentSeeder::class);
        }
    }

    private function settings(): void
    {
        $defaults = [
            'site_name' => config('site.name'),
            'tagline' => config('site.tagline'),
            'tagline_en' => 'Youth association from Niš',
            'founded_year' => '2021',
            'registered_on' => '1. februar 2023.',
            'city' => 'Niš',

            'hero_title' => 'Mladi iz Niša koji kroz projekte, radionice i saradnju menjaju svoju sredinu.',
            'hero_title_en' => 'Young people from Niš changing their community through projects, workshops and cooperation.',
            'hero_subtitle' => 'Nova Generacija je udruženje iz Niša. Gradimo moderno, odgovorno i solidarno društvo, u kojem svaki pojedinac ima priliku da doprinese i bude deo promena.',
            'hero_subtitle_en' => 'Nova Generacija is an association from Niš, Serbia. We are building a modern, responsible and caring society in which everyone has the chance to contribute and be part of change.',
            'hero_image_alt' => 'Niška tvrđava i most preko Nišave',
            'hero_layout' => 'split',
            'hero_effect' => true,

            // Only the numbers we know are real; the team adds the rest in the admin.
            'stats' => [
                ['value' => '2021', 'label' => 'godina osnivanja', 'label_en' => 'founded'],
                ['value' => '7', 'label' => 'gradova u kojima smo posmatrali izbore', 'label_en' => 'towns where we observed elections'],
                ['value' => '8', 'label' => 'oblasti rada', 'label_en' => 'areas of work'],
            ],

            'about_mission' => 'Nastali smo iz potrebe da gradimo moderno, odgovorno i solidarno društvo, u kojem svaki pojedinac ima priliku da doprinese i bude deo promena.',
            'about_mission_en' => 'We were founded out of the need to build a modern, responsible and caring society, in which every individual has the chance to contribute and be part of change.',
            'about_history' => "Nova Generacija je udruženje osnovano 2021. godine, a zvanično registrovano 1. februara 2023. godine, sa sedištem u Nišu. Nastali smo iz potrebe da gradimo moderno, odgovorno i solidarno društvo, u kojem svaki pojedinac ima priliku da doprinese i bude deo promena.\n\nNaš rad usmeren je na unapređenje položaja mladih, osnaživanje žena, podršku porodici i zaštitu najugroženijih. Poseban fokus stavljamo na promociju ljudskih i manjinskih prava, razvoj obrazovanja i kulture, kao i unapređenje zdravstvene zaštite i kvaliteta života svih građana.\n\nAktivno učestvujemo u društvenim procesima, sa posebnim akcentom na praćenje izbornih procesa i jačanje svesti o značaju demokratije i aktivnog građanstva. Kao organizacija, učestvovali smo u posmatranju izbora u Nišu, Zaječaru, Kosjeriću, Negotinu, Boru, Knjaževcu i Bajinoj Bašti.",
            'about_history_en' => "Nova Generacija is an association founded in 2021 and officially registered on 1 February 2023, based in Niš, Serbia. We were founded out of the need to build a modern, responsible and caring society, in which every individual has the chance to contribute and be part of change.\n\nOur work focuses on improving the position of young people, empowering women, supporting families and protecting the most vulnerable. We place particular emphasis on promoting human and minority rights, developing education and culture, and improving health care and the quality of life of all citizens.\n\nWe take an active part in social processes, with a particular focus on monitoring elections and raising awareness of the importance of democracy and active citizenship. As an organisation, we have taken part in election observation in Niš, Zaječar, Kosjerić, Negotin, Bor, Knjaževac and Bajina Bašta.",
            'about_values' => "Solidarnost: niko ne ostaje sam sa problemom.\nOdgovornost: prema zajednici, javnom novcu i datoj reči.\nJednake šanse: za mlade, žene, porodice i najugroženije.\nAktivno građanstvo: promene počinju od nas.",
            'about_values_en' => "Solidarity: no one is left alone with a problem.\nResponsibility: to the community, to public money and to our word.\nEqual opportunities: for young people, women, families and the most vulnerable.\nActive citizenship: change starts with us.",
            'about_nonpartisan' => 'Nova Generacija nije politička stranka i ne podržava nijednu stranku ni kandidata. Izbore pratimo da bismo doprineli poštenom i transparentnom izbornom procesu.',
            'about_nonpartisan_en' => 'Nova Generacija is not a political party and does not support any party or candidate. We monitor elections to contribute to a fair and transparent electoral process.',

            'join_intro' => 'Ako želiš da tvoj grad bude bolje mesto za život, ne moraš da čekaš da to neko drugi uradi. U Novoj Generaciji učiš kroz rad, upoznaješ ljude sličnih interesovanja i vidiš rezultate svog truda.',
            'join_intro_en' => 'If you want your city to be a better place to live, you don\'t have to wait for someone else to do it. At Nova Generacija you learn by doing, meet people with similar interests and see the results of your effort.',
            'join_ways' => "Volontiranje na akcijama i događajima\nČlanstvo u udruženju\nPisanje za blog\nFoto i video\nDruštvene mreže\nRad na projektima",
            'join_ways_en' => "Volunteering at actions and events\nMembership in the association\nWriting for the blog\nPhoto and video\nSocial media\nWorking on projects",
            'join_response_time' => 'Javljamo se u roku od 7 dana.',
            'join_response_time_en' => 'We get back to you within 7 days.',

            'instagram' => 'https://www.instagram.com/novageneracijanis',
            'tiktok' => 'https://www.tiktok.com/@novageneracija',

            'newsletter_intro' => 'Jednom mesečno: novi tekstovi, aktivnosti i pozivi da se uključiš.',
            'newsletter_intro_en' => 'Once a month: new texts, activities and invitations to get involved.',

            'seo_description' => 'Nova Generacija je udruženje mladih iz Niša. Programi, aktivnosti, analize, javne politike i blog, prijava za članstvo i volontiranje.',
            'seo_description_en' => 'Nova Generacija is a youth association from Niš, Serbia: programmes, activities, analysis, policy and the blog, and how to join or volunteer.',
        ];

        foreach ($defaults as $key => $value) {
            if (Setting::query()->where('key', $key)->doesntExist()) {
                Setting::set($key, $value);
            }
        }
    }

    private function programs(): void
    {
        // The eight areas of work named in the association's description.
        $programs = [
            ['spark', 'Mladi', 'Youth', 'Unapređenje položaja mladih u Nišu: učešće u odlučivanju, prilike za učenje i rad, prostor za ideje.', 'Improving the position of young people in Niš: a say in decisions, opportunities to learn and work, room for ideas.', 'Srednjoškolci i studenti, mladi do 30 godina.', 'Secondary school and university students, young people up to 30.'],
            ['venus', 'Osnaživanje žena', 'Empowering women', 'Podrška ženama da ravnopravno učestvuju u javnom životu, na tržištu rada i u zajednici.', 'Supporting women to take an equal part in public life, the labour market and the community.', 'Žene i devojke, posebno iz ranjivih grupa.', 'Women and girls, especially from vulnerable groups.'],
            ['home', 'Porodica', 'Family', 'Podrška porodicama i zaštita najugroženijih članova zajednice.', 'Supporting families and protecting the most vulnerable members of the community.', 'Porodice sa decom, samohrani roditelji, stariji.', 'Families with children, single parents, older people.'],
            ['scale', 'Ljudska i manjinska prava', 'Human and minority rights', 'Promocija ljudskih i manjinskih prava i jednakih šansi za sve građane.', 'Promoting human and minority rights and equal opportunities for all citizens.', 'Svi građani, posebno manjinske zajednice.', 'All citizens, minority communities in particular.'],
            ['book', 'Obrazovanje', 'Education', 'Radionice, predavanja i neformalno obrazovanje koje dopunjuje školu i fakultet.', 'Workshops, lectures and non-formal education that complement school and university.', 'Učenici, studenti i svi koji žele da uče.', 'Pupils, students and anyone who wants to learn.'],
            ['palette', 'Kultura', 'Culture', 'Razvoj kulturnog života grada i podrška mladim stvaraocima.', 'Developing the city\'s cultural life and supporting young creators.', 'Mladi umetnici, publika, kulturne ustanove.', 'Young artists, audiences, cultural institutions.'],
            ['heart', 'Zdravlje', 'Health', 'Unapređenje zdravstvene zaštite i kvaliteta života svih građana.', 'Improving health care and the quality of life of all citizens.', 'Svi građani Niša i okoline.', 'All citizens of Niš and the surrounding area.'],
            ['ballot', 'Praćenje izbora', 'Election monitoring', 'Posmatranje izbornih procesa i jačanje svesti o značaju demokratije i aktivnog građanstva. Do sada: Niš, Zaječar, Kosjerić, Negotin, Bor, Knjaževac i Bajina Bašta.', 'Observing electoral processes and raising awareness of democracy and active citizenship. So far: Niš, Zaječar, Kosjerić, Negotin, Bor, Knjaževac and Bajina Bašta.', 'Građani, posmatrači, lokalne zajednice.', 'Citizens, observers, local communities.'],
        ];

        foreach ($programs as $i => [$icon, $title, $titleEn, $summary, $summaryEn, $target, $targetEn]) {
            Program::firstOrCreate(['title' => $title], [
                'title_en' => $titleEn,
                'icon' => $icon,
                'summary' => $summary,
                'summary_en' => $summaryEn,
                'description' => "<p>{$summary}</p>",
                'description_en' => "<p>{$summaryEn}</p>",
                'target_group' => $target,
                'target_group_en' => $targetEn,
                'sort_order' => $i,
                'show_on_home' => $i < 6,
            ]);
        }
    }

    private function campaign(): void
    {
        if (Campaign::where('slug', 'zahtevamo-vanredne-izbore-u-nisu')->exists()) {
            return;
        }

        Campaign::create([
            'title' => 'Zahtevamo vanredne izbore u Nišu',
            'title_en' => 'We demand snap elections in Niš',
            'slug' => 'zahtevamo-vanredne-izbore-u-nisu',
            'summary' => 'Peticija za raspisivanje vanrednih lokalnih izbora u Nišu.',
            'summary_en' => 'A petition calling for snap local elections in Niš.',
            'body' => '<p>Pokrećemo ovu peticiju jer verujemo da Niš zaslužuje poštenu, odgovornu i transparentnu vlast. U poslednje vreme svedoci smo ozbiljnih afera, sumnji na korupciju i hapšenja gradskih funkcionera, što je dodatno narušilo poverenje građana u institucije koje bi trebalo da rade u njihovom interesu.</p>'
                . '<p>Grad u kojem živimo ne sme da funkcioniše na osnovu ličnih interesa, netransparentnih odluka i zloupotreba položaja. Niš mora biti grad u kojem se odluke donose u korist svih građana, gde postoji odgovornost za javni novac i gde zakon važi jednako za sve.</p>'
                . '<p>Zato tražimo raspisivanje vanrednih lokalnih izbora kao jedini demokratski način da građani ponovo odluče kome daju poverenje da vodi grad. Ova peticija je prilika da zajedno pokažemo da želimo promenu, da želimo sistem koji funkcioniše i grad koji ima budućnost.</p>'
                . '<p>Ovo je pitanje dostojanstva, pravde i odgovornosti.</p><p><strong>Zato, MORA SE MENJA.</strong></p>',
            'body_en' => '<p>We are launching this petition because we believe Niš deserves honest, accountable and transparent government. Recently we have witnessed serious scandals, suspicions of corruption and arrests of city officials, which have further undermined citizens\' trust in the institutions that should work in their interest.</p>'
                . '<p>The city we live in must not be run on personal interests, opaque decisions and abuse of office. Niš must be a city where decisions are made for the benefit of all citizens, where there is accountability for public money and where the law applies equally to everyone.</p>'
                . '<p>That is why we are calling for snap local elections as the only democratic way for citizens to decide again whom they trust to run the city. This petition is a chance to show together that we want change, a system that works and a city with a future.</p>'
                . '<p>This is a question of dignity, justice and accountability.</p>',
            'image' => $this->copyMedia('nis-tvrdjava-noc.jpg', 'campaigns'),
            'image_alt' => 'Stambol kapija Niške tvrđave noću',
            'collect_signatures' => true,
            'is_active' => true,
            'status' => 'published',
        ]);
    }

    private function pages(): void
    {
        $email = 'putem kontakt forme na sajtu';

        Page::firstOrCreate(['slug' => config('site.pages.privacy')], [
            'title' => 'Politika privatnosti',
            'title_en' => 'Privacy policy',
            'body' => <<<HTML
<p><em>Nacrt — pravni tekst pregleda i potvrđuje odgovorna osoba pre pokretanja sajta.</em></p>
<h2>Ko obrađuje podatke</h2>
<p>Rukovalac podacima je Udruženje Nova Generacija, sa sedištem u Nišu. Za sva pitanja o vašim podacima obratite nam se {$email}.</p>
<h2>Koje podatke prikupljamo i zašto</h2>
<ul>
<li><strong>Prijava „Pridruži se“:</strong> ime i prezime, imejl, telefon, godine, grad i interesovanja — da bismo vas kontaktirali u vezi sa članstvom i volontiranjem.</li>
<li><strong>Kontakt forma:</strong> ime, imejl, telefon i poruka — da bismo odgovorili na vaš upit.</li>
<li><strong>Potpis peticije:</strong> ime, prezime, grad, država, imejl, telefon i razlog — da bismo dokazali podršku peticiji nadležnima. Imejl adresu ne prikazujemo javno.</li>
<li><strong>Newsletter:</strong> imejl adresa — da bismo vam slali mesečne vesti. Odjava je moguća u svakom trenutku, linkom u svakom newsletteru.</li>
</ul>
<p>Pravni osnov obrade je vaš pristanak (član 12. Zakona o zaštiti podataka o ličnosti). Pristanak možete povući u bilo kom trenutku.</p>
<h2>Maloletna lica</h2>
<p>Za prijavu lica mlađeg od 18 godina potrebna je saglasnost roditelja ili staratelja, koja se potvrđuje u formi za prijavu.</p>
<h2>Koliko dugo čuvamo podatke</h2>
<p>Podatke čuvamo dok traje svrha zbog koje su prikupljeni (npr. trajanje kampanje ili članstva), a najduže dve godine od poslednjeg kontakta, osim ako zakon ne nalaže drugačije.</p>
<h2>Vaša prava</h2>
<p>Imate pravo na pristup, ispravku i brisanje podataka, ograničenje obrade, prenosivost podataka i prigovor, kao i pravo da podnesete pritužbu Povereniku za informacije od javnog značaja i zaštitu podataka o ličnosti.</p>
<h2>Kolačići i analitika</h2>
<p>Detalji su u <a href="/sr/politika-kolacica">Politici kolačića</a>.</p>
HTML,
            'body_en' => <<<HTML
<p><em>Draft — the legal text is reviewed and confirmed before the site goes live.</em></p>
<h2>Who processes your data</h2>
<p>The data controller is the Nova Generacija association, based in Niš, Serbia. For any question about your data, contact us via the contact form on this site.</p>
<h2>What we collect and why</h2>
<ul>
<li><strong>"Join us" form:</strong> name, email, phone, age, town and interests — to contact you about membership and volunteering.</li>
<li><strong>Contact form:</strong> name, email, phone and message — to reply to you.</li>
<li><strong>Petition signature:</strong> first and last name, town, country, email, phone and reason — to show the authorities the support for the petition. We never publish your email address.</li>
<li><strong>Newsletter:</strong> email address — to send you monthly news. You can unsubscribe at any time with the link in every newsletter.</li>
</ul>
<p>The legal basis is your consent (Article 12 of the Serbian Personal Data Protection Act). You may withdraw it at any time.</p>
<h2>Minors</h2>
<p>Applicants under 18 need the consent of a parent or guardian, confirmed in the application form.</p>
<h2>How long we keep data</h2>
<p>We keep data for as long as its purpose lasts (e.g. a campaign or membership), and no longer than two years after the last contact, unless the law requires otherwise.</p>
<h2>Your rights</h2>
<p>You have the right to access, rectify and erase your data, to restrict processing, to data portability and to object, and the right to lodge a complaint with the Commissioner for Information of Public Importance and Personal Data Protection.</p>
<h2>Cookies and analytics</h2>
<p>See the <a href="/en/cookie-policy">Cookie policy</a>.</p>
HTML,
        ]);

        Page::firstOrCreate(['slug' => config('site.pages.cookies')], [
            'title' => 'Politika kolačića',
            'title_en' => 'Cookie policy',
            'body' => <<<'HTML'
<p>Ovaj sajt koristi samo <strong>neophodne kolačiće</strong>, bez kojih forme ne mogu bezbedno da rade:</p>
<ul>
<li><code>XSRF-TOKEN</code> — zaštita formi od zloupotrebe (traje do 2 sata),</li>
<li>kolačić sesije — pamti izabrani jezik i poruke posle slanja forme (traje do 2 sata).</li>
</ul>
<p>Ne koristimo kolačiće za oglašavanje niti praćenje. Posećenost merimo alatom koji ne koristi kolačiće i ne prepoznaje pojedinačne posetioce. Video snimke prikazujemo preko YouTube „privacy-enhanced“ režima, koji ne postavlja kolačiće dok ne pokrenete snimak.</p>
<p>Obaveštenje o kolačićima možete zatvoriti; vaš izbor pamtimo samo u vašem pregledaču (localStorage), ne na serveru.</p>
HTML,
            'body_en' => <<<'HTML'
<p>This site uses only <strong>strictly necessary cookies</strong>, without which the forms cannot work securely:</p>
<ul>
<li><code>XSRF-TOKEN</code> — protects forms against abuse (up to 2 hours),</li>
<li>a session cookie — remembers your language and the messages shown after sending a form (up to 2 hours).</li>
</ul>
<p>We use no advertising or tracking cookies. We measure visits with a tool that uses no cookies and does not identify individual visitors. Videos are embedded in YouTube's privacy-enhanced mode, which sets no cookies until you play a video.</p>
<p>You can dismiss the cookie notice; your choice is stored only in your browser (localStorage), not on our server.</p>
HTML,
        ]);
    }

    private function photos(): void
    {
        if (Photo::exists()) {
            return;
        }

        $photos = [
            ['nis-tvrdjava-most.jpg', 'Most preko Nišave i ulaz u Nišku tvrđavu', 'The bridge over the Nišava and the entrance to Niš Fortress'],
            ['nis-park.jpg', 'Park u centru Niša', 'A park in the centre of Niš'],
            ['nis-narodno-pozoriste.jpg', 'Narodno pozorište u Nišu', 'The National Theatre in Niš'],
            ['nis-nisava-noc.jpg', 'Kej Nišave noću', 'The Nišava riverbank at night'],
            ['nis-univerzitet.jpg', 'Zgrada Univerziteta u Nišu', 'The University of Niš building'],
            ['nis-bubanj.jpg', 'Spomen-park Bubanj', 'Bubanj Memorial Park'],
            ['nis-tvrdjava-cb.jpg', 'Niška tvrđava, crno-bela fotografija', 'Niš Fortress, black and white'],
        ];

        foreach ($photos as $i => [$file, $alt, $altEn]) {
            Photo::create([
                'image' => $this->copyMedia($file, 'photos'),
                'alt' => $alt,
                'alt_en' => $altEn,
                'sort_order' => $i,
            ]);
        }
    }

    /** Copies a bundled photo (database/seeders/media) to the public disk. */
    private function copyMedia(string $file, string $directory): ?string
    {
        $source = database_path("seeders/media/{$file}");

        if (! is_file($source)) {
            return null;
        }

        $path = "{$directory}/{$file}";
        Storage::disk('public')->put($path, file_get_contents($source));

        return $path;
    }
}
