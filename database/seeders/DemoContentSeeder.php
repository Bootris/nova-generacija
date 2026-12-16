<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Conference;
use App\Models\MediaMention;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Example content so every section of a local install can be seen and styled
 * (SEED_DEMO=true). Every title starts with "Primer:" / "Example:" so nothing
 * here can be mistaken for a real activity. Never seed this in production.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Post::where('title', 'like', 'Primer:%')->exists()) {
            return;
        }

        $program = fn (string $title) => Program::where('title', $title)->value('id');
        $lorem = '<p>Ovo je primer teksta koji pokazuje kako izgleda stranica. Pravi sadržaj unosi se kroz admin panel i zamenjuje ovaj tekst.</p><p>Tekst može imati podnaslove, liste, citate i fotografije. Urednik ga pregleda pre objave.</p><h2>Podnaslov</h2><ul><li>Prva stavka</li><li>Druga stavka</li></ul><blockquote>Kratak citat koji izdvaja najvažniju misao teksta.</blockquote><p>Završni pasus sa zaključkom i pozivom da se čitalac uključi.</p>';
        $loremEn = '<p>This is example text that shows how the page looks. Real content is entered in the admin panel and replaces this text.</p><p>A text can have subheadings, lists, quotes and photos. An editor reviews it before it is published.</p>';

        $activities = [
            ['Primer: Radionica o aktivnom građanstvu', 'Example: Active citizenship workshop', 'workshop', 'Obrazovanje', 'nis-univerzitet.jpg', 12],
            ['Primer: Posmatranje lokalnih izbora', 'Example: Local election observation', 'observation', 'Praćenje izbora', 'nis-tvrdjava-most.jpg', 30],
            ['Primer: Akcija uređenja parka', 'Example: Park clean-up action', 'action', 'Mladi', 'nis-park.jpg', 45],
            ['Primer: Predavanje o pravima mladih', 'Example: Lecture on youth rights', 'lecture', 'Ljudska i manjinska prava', 'nis-narodno-pozoriste.jpg', 60],
        ];

        foreach ($activities as [$title, $titleEn, $kind, $programTitle, $image, $daysAgo]) {
            Activity::create([
                'title' => $title,
                'title_en' => $titleEn,
                'kind' => $kind,
                'happened_on' => now()->subDays($daysAgo),
                'location' => 'Niš',
                'body' => $lorem,
                'body_en' => $loremEn,
                'featured_image' => $this->media($image, 'activities'),
                'image_alt' => $title,
                'program_id' => $program($programTitle),
                'status' => Activity::STATUS_PUBLISHED,
            ]);
        }

        // Analyses and policy papers are blog categories; they are listed without a photo.
        $posts = [
            ['Primer: Položaj mladih na tržištu rada u Nišu', 'Example: Young people on the labour market in Niš', 'Mladi', 'Analize', 5],
            ['Primer: Šta su pokazala posmatranja izbora', 'Example: What election observation showed', 'Praćenje izbora', 'Analize', 20],
            ['Primer: Predlog za lokalni omladinski budžet', 'Example: A proposal for a local youth budget', 'Mladi', 'Javne politike', 35],
            ['Primer: Zašto sam postala volonterka', 'Example: Why I became a volunteer', null, 'Mladi i zajednica', 3],
            ['Primer: Niš kakav želimo za deset godina', 'Example: The Niš we want in ten years', null, 'Lokalna sredina', 15],
        ];

        foreach ($posts as [$title, $titleEn, $programTitle, $category, $daysAgo]) {
            $isPublication = in_array($category, ['Analize', 'Javne politike'], true);

            Post::create([
                'title' => $title,
                'title_en' => $titleEn,
                'excerpt' => 'Kratak uvod u tekst: dve rečenice koje objašnjavaju o čemu je reč i zašto je važno.',
                'excerpt_en' => 'A short introduction: two sentences explaining what the text is about and why it matters.',
                'body' => $lorem,
                'body_en' => $loremEn,
                'program_id' => $programTitle ? $program($programTitle) : null,
                'category_id' => Category::where('name', $category)->value('id'),
                'author_name' => 'Ime Prezime',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays($daysAgo),
                'featured_image' => $isPublication ? null : $this->media($daysAgo < 10 ? 'nis-nisava-noc.jpg' : 'nis-tvrdjava-cb.jpg', 'posts'),
                'show_on_home' => ! $isPublication,
            ]);
        }

        Conference::create([
            'title' => 'Primer: Forum mladih Niš',
            'title_en' => 'Example: Niš Youth Forum',
            'edition' => 'Forum ' . now()->addMonths(2)->year,
            'starts_at' => now()->addMonths(2)->setTime(10, 0),
            'ends_at' => now()->addMonths(2)->setTime(17, 0),
            'venue' => 'Mesto održavanja',
            'city' => 'Niš',
            'summary' => 'Primer najave konferencije: tema, ko dolazi i zašto vredi doći.',
            'summary_en' => 'Example conference announcement: the topic, who is coming and why it is worth attending.',
            'body' => $lorem,
            'body_en' => $loremEn,
            'cover_image' => $this->media('nis-narodno-pozoriste.jpg', 'forum'),
            'agenda' => [
                ['time' => '10:00', 'title' => 'Otvaranje foruma', 'title_en' => 'Opening', 'speaker' => 'Ime Prezime'],
                ['time' => '10:30', 'title' => 'Panel: mladi i lokalna samouprava', 'title_en' => 'Panel: youth and local government', 'speaker' => 'Moderator'],
                ['time' => '13:00', 'title' => 'Radionice u grupama', 'title_en' => 'Group workshops', 'speaker' => null],
            ],
            'speakers' => [
                ['name' => 'Ime Prezime', 'role' => 'Govornik', 'role_en' => 'Speaker', 'photo' => null],
                ['name' => 'Ime Prezime', 'role' => 'Moderatorka', 'role_en' => 'Moderator', 'photo' => null],
            ],
            'status' => 'published',
        ]);

        foreach ([['Primer medija', 7], ['Primer portala', 25], ['Primer televizije', 50]] as [$outlet, $daysAgo]) {
            MediaMention::create([
                'title' => 'Primer: naslov teksta o Novoj Generaciji',
                'outlet' => $outlet,
                'published_on' => now()->subDays($daysAgo),
                'url' => 'https://example.com/',
            ]);
        }

        foreach ([['Primer Ime', 'Predsednik udruženja', 'President', 'board'], ['Primer Ime', 'Koordinatorka projekata', 'Project coordinator', 'board'], ['Primer Ime', 'Volonter', 'Volunteer', 'team']] as $i => [$name, $role, $roleEn, $group]) {
            TeamMember::create(['name' => $name, 'role' => $role, 'role_en' => $roleEn, 'group' => $group, 'sort_order' => $i,
                'bio' => 'Jedna rečenica o tome čime se bavi u udruženju.', 'bio_en' => 'One sentence about what they do in the association.']);
        }

        foreach (['Primer institucije', 'Primer organizacije'] as $i => $name) {
            Partner::create(['name' => $name, 'kind' => $i ? 'organization' : 'institution', 'sort_order' => $i]);
        }
    }

    private function media(string $file, string $directory): ?string
    {
        $source = database_path("seeders/media/{$file}");

        if (! is_file($source)) {
            return null;
        }

        $path = "{$directory}/demo-{$file}";
        Storage::disk('public')->put($path, file_get_contents($source));

        return $path;
    }
}
