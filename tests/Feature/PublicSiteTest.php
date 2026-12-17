<?php

namespace Tests\Feature;

use App\Mail\ContactFormConfirmation;
use App\Mail\ContactFormSubmitted;
use App\Mail\MembershipApplicationConfirmation;
use App\Mail\MembershipApplicationSubmitted;
use App\Models\Activity;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\MembershipApplication;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    private const PETITION = 'zahtevamo-vanredne-izbore-u-nisu';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['site.seed_demo' => false]);
        $this->seed(DatabaseSeeder::class);
        Setting::set('join_notify_email', 'tim@example.test');
        Setting::set('contact_notify_email', 'tim@example.test');
    }

    private function publishedPost(array $attributes = []): Post
    {
        return Post::create($attributes + [
            'category_id' => Category::where('slug', 'analize')->value('id'),
            'title' => 'Položaj mladih', 'slug' => 'polozaj-mladih',
            'excerpt' => 'Uvod', 'body' => '<p>Telo teksta</p>',
            'status' => Post::STATUS_PUBLISHED, 'published_at' => now()->subDay(),
        ]);
    }

    public function test_menu_links_back_to_the_home_page_in_both_languages(): void
    {
        $this->get('/sr/blog')->assertOk()->assertSee('href="' . url('/sr') . '"', false)->assertSee('Početna');
        $this->get('/en/blog')->assertOk()->assertSee('href="' . url('/en') . '"', false)->assertSee('>Home<', false);
    }

    public function test_home_hero_shows_the_background_video_layout_and_rotating_messages(): void
    {
        $this->get('/sr')->assertOk()->assertDontSee('<video', false)->assertDontSee('data-rotator', false);

        Setting::set('hero_video', 'branding/hero.mp4');
        Setting::set('hero_layout', 'full');
        Setting::set('hero_effect', true);
        Setting::set('hero_messages', [['text' => 'Druga poruka', 'text_en' => 'Second message']]);

        $this->get('/sr')->assertOk()
            ->assertSee('branding/hero.mp4', false)
            ->assertSee('hero-scrim', false)
            ->assertSee('media-fx', false)
            ->assertSee('data-hero-pause', false)
            ->assertSee('Druga poruka');
        $this->get('/en')->assertOk()->assertSee('Second message')->assertDontSee('Druga poruka');

        Setting::set('hero_layout', 'split');
        Setting::set('hero_effect', false);
        $this->get('/sr')->assertOk()->assertDontSee('hero-scrim', false)->assertDontSee('media-fx', false);
    }

    public function test_a_video_can_stand_in_for_the_main_photo(): void
    {
        $this->publishedPost(['featured_video' => 'posts/video/klip.mp4']);

        $this->get('/sr/blog')->assertOk()->assertSee('posts/video/klip.mp4#t=0.1', false);
        $this->get('/sr/blog/polozaj-mladih')->assertOk()
            ->assertSee('posts/video/klip.mp4', false)
            ->assertSee('data-autoplay', false);
    }

    public function test_an_expired_form_goes_back_with_the_input_and_a_message(): void
    {
        // Laravel skips the CSRF check in tests; switch it back on for this one.
        $this->app->bind(ValidateCsrfToken::class, fn ($app) => new class($app, $app['encrypter']) extends ValidateCsrfToken
        {
            protected function runningUnitTests()
            {
                return false;
            }
        });

        $this->from('/sr/pridruzi-se')
            ->post('/forms/join', ['_token' => 'stari-token', 'full_name' => 'Ana Anić', 'email' => 'ana@example.test', 'locale' => 'sr'])
            ->assertRedirect('/sr/pridruzi-se')
            ->assertSessionHas('form_expired', 'forms.join')
            ->assertSessionHasInput('full_name', 'Ana Anić');
        $this->assertDatabaseCount('membership_applications', 0);

        $this->get('/sr/pridruzi-se')->assertOk()
            ->assertSee('Stranica je bila predugo otvorena')
            ->assertSee('value="Ana Anić"', false);
    }

    public function test_drafts_open_only_through_the_signed_admin_preview(): void
    {
        $post = $this->publishedPost(['status' => Post::STATUS_DRAFT, 'published_at' => null]);
        $activity = Activity::create(['title' => 'Radionica', 'slug' => 'radionica', 'kind' => 'workshop', 'happened_on' => now(), 'status' => Post::STATUS_REVIEW]);

        foreach ([$post, $activity] as $record) {
            $this->get($record->url('sr'))->assertNotFound();
            $this->get($record->url('sr') . '?pregled=1')->assertNotFound();
            $this->get($record->previewUrl('sr') . 'x')->assertNotFound();

            $this->get($record->previewUrl('sr'))->assertOk()
                ->assertSee('Ova stranica još nije javna')
                ->assertSee('noindex, nofollow', false);
            $this->get($record->previewUrl('en'))->assertOk()->assertSee('not public yet');
            $this->assertSame($record->previewUrl(), $record->adminViewUrl());
        }

        $link = $post->previewUrl('sr');
        $this->travel(25)->hours();
        $this->get($link)->assertNotFound();
        $this->travelBack();
    }

    public function test_root_redirects_to_the_serbian_home_page(): void
    {
        $this->get('/')->assertRedirect('/sr');
    }

    public function test_every_page_opens_in_both_languages(): void
    {
        $this->publishedPost();

        foreach ([
            '/sr', '/sr/o-nama', '/sr/o-nama/tim', '/sr/o-nama/partneri', '/sr/programi', '/sr/programi/mladi',
            '/sr/blog', '/sr/blog/polozaj-mladih', '/sr/blog?kategorija=analize', '/sr/aktivnosti', '/sr/u-medijima', '/sr/kampanje', '/sr/kampanje/' . self::PETITION, '/sr/pridruzi-se',
            '/sr/kontakt', '/sr/politika-privatnosti', '/sr/politika-kolacica',
            '/en', '/en/about', '/en/about/team', '/en/about/partners', '/en/programmes', '/en/programmes/mladi',
            '/en/blog', '/en/blog/polozaj-mladih', '/en/activities', '/en/in-the-media', '/en/campaigns', '/en/campaigns/' . self::PETITION, '/en/join',
            '/en/contact', '/en/privacy-policy', '/en/cookie-policy',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_pages_link_to_their_other_language_version(): void
    {
        $this->get('/sr/o-nama')
            ->assertSee('<html lang="sr-Latn"', false)
            ->assertSee('hreflang="en" href="' . url('/en/about') . '"', false);

        $this->get('/en/about')->assertSee('Join us');
    }

    public function test_english_page_falls_back_to_serbian_text_with_a_note(): void
    {
        $this->publishedPost();

        $this->get('/en/blog/polozaj-mladih')
            ->assertOk()
            ->assertSee('Telo teksta')
            ->assertSee(__('site.posts.in_english_missing', [], 'en'));
    }

    public function test_drafts_and_scheduled_texts_are_not_public(): void
    {
        $this->publishedPost(['status' => Post::STATUS_REVIEW]);
        $this->get('/sr/blog/polozaj-mladih')->assertNotFound();

        $this->publishedPost(['slug' => 'zakazano', 'published_at' => now()->addDay()]);
        $this->get('/sr/blog/zakazano')->assertNotFound();
    }

    public function test_analyses_and_policy_papers_live_in_the_blog(): void
    {
        $this->publishedPost();
        $this->publishedPost(['slug' => 'volontiranje', 'title' => 'Zašto volontiram', 'category_id' => Category::where('slug', 'mladi-i-zajednica')->value('id')]);

        $this->get('/sr/blog?kategorija=analize')->assertSee('Položaj mladih')->assertDontSee('Zašto volontiram');

        // Home: analyses in their own block, the rest under "Sa bloga"; no separate menu items.
        $this->get('/sr')
            ->assertSeeInOrder(['Analize i javne politike', 'Položaj mladih', 'Sa bloga', 'Zašto volontiram'])
            ->assertDontSee('href="' . url('/sr/analize') . '"', false)
            ->assertDontSee('href="' . url('/sr/javne-politike') . '"', false);
    }

    public function test_old_analysis_and_policy_urls_redirect_to_the_blog(): void
    {
        $this->get('/sr/analize')->assertStatus(301)->assertRedirect(url('/sr/blog?kategorija=analize'));
        $this->get('/sr/javne-politike')->assertStatus(301)->assertRedirect(url('/sr/blog?kategorija=javne-politike'));
        $this->get('/sr/analize/polozaj-mladih')->assertStatus(301)->assertRedirect(url('/sr/blog/polozaj-mladih'));
        $this->get('/en/policy/some-paper')->assertStatus(301)->assertRedirect(url('/en/blog/some-paper'));
    }

    public function test_forum_is_not_on_the_site_while_switched_off(): void
    {
        $this->get('/sr/forum')->assertNotFound();
        $this->get('/en/forum')->assertNotFound();
        $this->get('/sr')->assertDontSee('href="' . url('/sr/forum') . '"', false);
        $this->get('/sitemap.xml')->assertDontSee('/forum');
    }

    public function test_unknown_english_url_shows_an_english_404(): void
    {
        $this->get('/en/does-not-exist')->assertNotFound()->assertSee('Page not found.');
    }

    public function test_old_wordpress_urls_redirect_permanently(): void
    {
        $this->get('/potpisi-peticiju')->assertRedirect('/sr/kampanje/' . self::PETITION)->assertStatus(301);
        $this->get('/hello-world')->assertStatus(301);
    }

    public function test_join_form_stores_the_application_and_sends_both_emails(): void
    {
        Mail::fake();

        $this->post('/forms/join', [
            'locale' => 'en', 'full_name' => 'Ana Anić', 'email' => 'ana@example.test', 'age' => 22,
            'city' => 'Niš', 'interests' => ['volunteering', 'writing'], 'consent' => '1',
        ])->assertRedirect(url('/en/join') . '#prijava')->assertSessionHas('joined');

        $application = MembershipApplication::firstOrFail();
        $this->assertSame(['volunteering', 'writing'], $application->interests);
        $this->assertSame('en', $application->locale);
        Mail::assertSent(MembershipApplicationSubmitted::class, fn ($mail) => $mail->hasTo('tim@example.test'));
        Mail::assertSent(MembershipApplicationConfirmation::class, fn ($mail) => $mail->hasTo('ana@example.test') && $mail->locale === 'en');
    }

    public function test_join_form_needs_only_name_email_age_and_consent(): void
    {
        Mail::fake();

        $this->post('/forms/join', ['locale' => 'sr', 'full_name' => 'Marko', 'email' => 'marko@example.test', 'age' => 25])
            ->assertSessionHasErrors('consent');
        $this->assertDatabaseCount('membership_applications', 0);

        $this->post('/forms/join', ['locale' => 'sr', 'full_name' => 'Marko', 'email' => 'marko@example.test', 'age' => 25, 'consent' => '1'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('joined');

        $application = MembershipApplication::firstOrFail();
        $this->assertNull($application->city);
        $this->assertEmpty($application->interests);
        Mail::assertSent(MembershipApplicationSubmitted::class, fn ($mail) => str_contains($mail->render(), 'Marko'));
        Mail::assertSent(MembershipApplicationConfirmation::class, fn ($mail) => str_contains($mail->render(), 'Marko'));

        $this->get('/sr/pridruzi-se')->assertOk()->assertSee('data-guard', false)->assertSee('data-guard-status', false);
    }

    public function test_minors_need_parental_consent_to_join(): void
    {
        Mail::fake();
        $form = [
            'full_name' => 'Mlađi Član', 'email' => 'mladji@example.test', 'age' => 15,
            'city' => 'Niš', 'interests' => ['projects'], 'consent' => '1',
        ];

        $this->post('/forms/join', $form)->assertSessionHasErrors('parental_consent');
        $this->assertDatabaseCount('membership_applications', 0);

        $this->post('/forms/join', $form + ['parental_consent' => '1'])->assertSessionHasNoErrors();
        $this->assertTrue(MembershipApplication::firstOrFail()->parental_consent);
    }

    public function test_forms_require_consent_and_ignore_bots(): void
    {
        Mail::fake();

        $this->post('/forms/contact', ['name' => 'A', 'email' => 'a@example.test', 'message' => 'Zdravo'])
            ->assertSessionHasErrors('consent');

        $this->post('/forms/contact', [
            'name' => 'Bot', 'email' => 'bot@example.test', 'message' => 'Spam', 'consent' => '1', 'website' => 'http://spam',
        ]);
        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_contact_form_stores_the_message_and_sends_emails(): void
    {
        Mail::fake();

        $this->post('/forms/contact', [
            'name' => 'Novinarka', 'email' => 'press@example.test', 'message' => 'Upit medija', 'consent' => '1',
        ])->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'press@example.test']);
        Mail::assertSent(ContactFormSubmitted::class);
        Mail::assertSent(ContactFormConfirmation::class);
    }

    public function test_emails_render_in_the_applicants_language(): void
    {
        $application = MembershipApplication::create([
            'full_name' => 'Ana Anić', 'email' => 'ana@example.test', 'age' => 16, 'city' => 'Niš',
            'interests' => ['photo_video'], 'parental_consent' => true, 'locale' => 'en',
        ]);
        $message = \App\Models\ContactMessage::create(['name' => 'Ana', 'email' => 'ana@example.test', 'message' => 'Zdravo']);

        $this->assertStringContainsString('Ana Anić', (new MembershipApplicationSubmitted($application))->render());
        $this->assertStringContainsString('Photo and video', (new MembershipApplicationConfirmation($application))->locale('en')->render());
        $this->assertStringContainsString('Zdravo', (new ContactFormSubmitted($message))->render());
        $this->assertStringContainsString('Zdravo', (new ContactFormConfirmation($message))->render());
    }

    public function test_petition_counts_one_signature_per_email(): void
    {
        $campaign = Campaign::where('slug', self::PETITION)->firstOrFail();
        $signature = [
            'first_name' => 'Petar', 'last_name' => 'Petrović', 'city' => 'Niš',
            'email' => 'petar@example.test', 'consent' => '1',
        ];

        $this->post("/forms/campaigns/{$campaign->slug}/sign", $signature)->assertSessionHas('signed');
        $this->post("/forms/campaigns/{$campaign->slug}/sign", $signature)->assertSessionHasErrors('email');

        $this->assertSame(1, $campaign->signatures()->count());
        $this->get($campaign->url())->assertSee('1 potpis');
    }

    public function test_closed_petition_does_not_accept_signatures(): void
    {
        $campaign = Campaign::where('slug', self::PETITION)->firstOrFail();
        $campaign->update(['is_active' => false]);

        $this->post("/forms/campaigns/{$campaign->slug}/sign", [
            'first_name' => 'A', 'last_name' => 'B', 'email' => 'a@example.test', 'consent' => '1',
        ])->assertNotFound();
        $this->get($campaign->url())->assertSee(__('site.campaign.closed'));
    }

    public function test_newsletter_subscribe_and_unsubscribe(): void
    {
        $this->from('/en/blog')->post('/forms/newsletter', ['email' => 'Reader@Example.test', 'consent' => '1', 'locale' => 'en'])
            ->assertRedirect(url('/en/blog') . '#newsletter');

        $subscriber = NewsletterSubscriber::firstOrFail();
        $this->assertSame('reader@example.test', $subscriber->email);
        $this->assertSame('en', $subscriber->locale);

        $this->get("/newsletter/unsubscribe/{$subscriber->token}")->assertOk()->assertSee('unsubscribed', false);
        $this->assertNotNull($subscriber->fresh()->unsubscribed_at);
        $this->assertSame(0, NewsletterSubscriber::active()->count());
    }

    public function test_sitemap_lists_both_languages(): void
    {
        $this->publishedPost();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(url('/sr/blog/polozaj-mladih'), false)
            ->assertSee('hreflang="en" href="' . url('/en/blog/polozaj-mladih') . '"', false)
            ->assertDontSee('/sr/analize');
    }

    public function test_robots_points_to_the_absolute_sitemap_url(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: ' . url('/sitemap.xml'), false);
    }

    public function test_api_returns_english_text_when_asked(): void
    {
        $this->publishedPost(['title_en' => 'Youth in Niš']);

        $this->getJson('/api/v1/posts?category=analize&lang=en')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Youth in Niš')
            ->assertJsonPath('data.0.category.name', 'Analysis')
            ->assertJsonPath('data.0.url', url('/en/blog/polozaj-mladih'));
        $this->getJson('/api/v1/settings')->assertOk()->assertJsonPath('name', 'Nova Generacija');
    }
}
