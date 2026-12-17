<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin panel path
    |--------------------------------------------------------------------------
    | URL segment where the Filament admin is mounted. Give each deployment a
    | random slug in production (e.g. admin-x7k2p9) via ADMIN_PATH.
    */

    'admin_path' => env('ADMIN_PATH', 'admin'),

    /*
    |--------------------------------------------------------------------------
    | Identity defaults
    |--------------------------------------------------------------------------
    | Used when seeding a fresh site. After seeding, the live values are edited
    | in Admin → Podešavanja sajta (the database always wins over these).
    */

    'name' => env('SITE_NAME', 'Nova Generacija'),
    'short_name' => env('SITE_SHORT_NAME', 'Nova Generacija'),
    'tagline' => env('SITE_TAGLINE', 'Udruženje mladih iz Niša'),

    /*
    | Site languages. Serbian (Latin script) is primary and required in the
    | admin; English is optional per field and falls back to Serbian.
    */
    'locales' => [
        'sr' => 'Srpski',
        'en' => 'English',
    ],

    /*
    | Design tokens — the one place for brand colors and fonts. The CSS reads
    | them as custom properties (see components/site-layout), so a new logo or
    | a different blue is a config change (or Admin → Podešavanja → Identitet),
    | not a CSS rewrite.
    */
    'brand' => [
        'blue' => env('BRAND_BLUE', '#022F70'),        // logo navy: menu, headings, footer
        'blue_bright' => env('BRAND_BLUE_BRIGHT', '#0265D2'), // logo arrow highlight: links, focus
        'accent' => env('BRAND_ACCENT', '#E8857F'),    // pastel red: "Pridruži se", highlights
        'surface' => env('BRAND_SURFACE', '#F5F7FB'),  // light section background
        'ink' => env('BRAND_INK', '#1A1F2B'),          // body text
        'font_heading' => env('BRAND_FONT_HEADING', 'Montserrat'),
        'font_body' => env('BRAND_FONT_BODY', 'Inter'),
    ],

    /*
    | Seeded admin account (change the password immediately after first login).
    */
    'admin' => [
        'name' => env('SEED_ADMIN_NAME', 'Administrator'),
        'email' => env('SEED_ADMIN_EMAIL', 'admin@example.com'),
        'password' => env('SEED_ADMIN_PASSWORD', 'password'),
    ],

    /*
    | Seed example activities, texts and media links so a fresh install shows
    | every section. Never enable in production — real content goes in via the admin.
    */
    'seed_demo' => env('SEED_DEMO', false),

    /*
    | Blog categories created on first seed (name SR => name EN).
    */
    'categories' => [
        'Analize' => 'Analysis',
        'Javne politike' => 'Policy',
        'Mladi i zajednica' => 'Youth and community',
        'Obrazovanje' => 'Education',
        'Prava i jednakost' => 'Rights and equality',
        'Kultura' => 'Culture',
        'Lokalna sredina' => 'Local community',
        'Iz rada organizacije' => 'From our work',
    ],

    /*
    | Blog categories shown as "Analize i javne politike" on the home page
    | (slugs of rows in `categories`; they used to be separate sections).
    */
    'publication_categories' => ['analize', 'javne-politike'],

    /*
    | Optional sections. The Forum (conference editions) is off: its pages,
    | menu item, home block and admin module are hidden; data stays in the DB.
    */
    'features' => [
        'forum' => (bool) env('FEATURE_FORUM', false),
    ],

    /*
    | Fixed pages (slugs of rows in the `pages` table).
    */
    // Largest video the admin accepts, in KB (hero background, featured videos).
    // PHP's own limit is raised in public/.user.ini; nginx needs client_max_body_size to match.
    'video_max_kb' => (int) env('UPLOAD_MAX_KB', 40960),

    'pages' => [
        'privacy' => 'politika-privatnosti',
        'cookies' => 'politika-kolacica',
    ],

    /*
    | Old novageneracija.rs (WordPress) addresses → new paths. 301 redirects.
    */
    'redirects' => [
        '/potpisi-peticiju' => '/sr/kampanje/zahtevamo-vanredne-izbore-u-nisu',
        '/politika-kolacica' => '/sr/politika-kolacica',
        '/hello-world' => '/sr/blog',
        '/category/uncategorized' => '/sr/blog',
    ],

    /*
    |--------------------------------------------------------------------------
    | Studio signature
    |--------------------------------------------------------------------------
    | The small "MVP Project" mark in the footer (<x-studio-mark />). It links
    | to the studio's portfolio once MVP_PROJECT_URL is set; empty = plain text.
    */

    'studio' => [
        'name' => 'MVP Project',
        'url' => env('MVP_PROJECT_URL'),
    ],

];
