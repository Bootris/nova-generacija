<?php

namespace Tests\Feature;

use App\Mail\ContactFormConfirmation;
use App\Mail\ContactFormSubmitted;
use App\Mail\MembershipApplicationConfirmation;
use App\Mail\MembershipApplicationSubmitted;
use App\Models\Campaign;
use App\Models\MembershipApplication;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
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
            'type' => 'analysis', 'title' => 'Položaj mladih', 'slug' => 'polozaj-mladih',
            'excerpt' => 'Uvod', 'body' => '<p>Telo teksta</p>',
            'status' => Post::STATUS_PUBLISHED, 'published_at' => now()->subDay(),
        ]);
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
            '/sr/analize', '/sr/analize/polozaj-mladih', '/sr/javne-politike', '/sr/blog', '/sr/aktivnosti',
            '/sr/forum', '/sr/u-medijima', '/sr/kampanje', '/sr/kampanje/' . self::PETITION, '/sr/pridruzi-se',
            '/sr/kontakt', '/sr/politika-privatnosti', '/sr/politika-kolacica',
            '/en', '/en/about', '/en/about/team', '/en/about/partners', '/en/programmes', '/en/programmes/mladi',
            '/en/analysis', '/en/analysis/polozaj-mladih', '/en/policy', '/en/blog', '/en/activities',
            '/en/forum', '/en/in-the-media', '/en/campaigns', '/en/campaigns/' . self::PETITION, '/en/join',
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

        $this->get('/en/analysis/polozaj-mladih')
            ->assertOk()
            ->assertSee('Telo teksta')
            ->assertSee(__('site.posts.in_english_missing', [], 'en'));
    }

    public function test_drafts_and_wrong_sections_are_not_public(): void
    {
        $this->publishedPost(['status' => Post::STATUS_REVIEW]);
        $this->get('/sr/analize/polozaj-mladih')->assertNotFound();

        $this->publishedPost(['slug' => 'blog-tekst', 'type' => 'blog']);
        $this->get('/sr/analize/blog-tekst')->assertNotFound();
        $this->get('/sr/blog/blog-tekst')->assertOk();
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
            ->assertSee(url('/sr/analize/polozaj-mladih'), false)
            ->assertSee('hreflang="en" href="' . url('/en/analysis/polozaj-mladih') . '"', false);
    }

    public function test_robots_points_to_the_absolute_sitemap_url(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: ' . url('/sitemap.xml'), false);
    }

    public function test_api_returns_english_text_when_asked(): void
    {
        $this->publishedPost(['title_en' => 'Youth in Niš']);

        $this->getJson('/api/v1/posts?type=analysis&lang=en')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Youth in Niš')
            ->assertJsonPath('data.0.url', url('/en/analysis/polozaj-mladih'));
        $this->getJson('/api/v1/posts?type=nope')->assertUnprocessable();
        $this->getJson('/api/v1/settings')->assertOk()->assertJsonPath('name', 'Nova Generacija');
    }
}
