<?php

namespace Tests\Feature;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Models\Activity;
use App\Models\Campaign;
use App\Models\CampaignSignature;
use App\Models\Category;
use App\Models\Conference;
use App\Models\ContactMessage;
use App\Models\MediaMention;
use App\Models\MembershipApplication;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Program;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function url(string $path = ''): string
    {
        return '/' . config('site.admin_path') . $path;
    }

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function makePost(array $attributes = []): Post
    {
        return Post::create($attributes + [
            'type' => 'analysis', 'title' => 'Analiza', 'body' => '<p>x</p>',
            'status' => Post::STATUS_PUBLISHED, 'published_at' => now(),
        ]);
    }

    private function seedOneOfEach(): void
    {
        $program = Program::create(['title' => 'Mladi', 'icon' => 'spark']);
        $this->makePost(['program_id' => $program->id]);
        Category::create(['name' => 'Lokalna sredina']);
        Activity::create(['title' => 'Radionica', 'kind' => 'workshop', 'happened_on' => now(), 'status' => 'published']);
        Conference::create(['title' => 'Forum', 'starts_at' => now()->addMonth(), 'status' => 'published']);
        TeamMember::create(['name' => 'Ime Prezime', 'role' => 'Koordinatorka', 'group' => 'team']);
        Partner::create(['name' => 'Partner', 'kind' => 'partner']);
        MediaMention::create(['outlet' => 'Portal', 'title' => 'Tekst', 'url' => 'https://example.com', 'published_on' => now()]);
        $campaign = Campaign::create(['title' => 'Peticija', 'collect_signatures' => true, 'status' => 'published']);
        CampaignSignature::create(['campaign_id' => $campaign->id, 'first_name' => 'Ana', 'last_name' => 'Anić', 'email' => 'ana@example.test']);
        Page::create(['title' => 'Politika privatnosti', 'slug' => 'politika-privatnosti', 'body' => '<p>x</p>']);
        Photo::create(['image' => 'photos/x.jpg', 'alt' => 'Niš']);
        ContactMessage::create(['name' => 'Posetilac', 'email' => 'p@example.test', 'message' => 'Upit']);
        MembershipApplication::create([
            'full_name' => 'Marko Marković', 'email' => 'm@example.test', 'age' => 20, 'city' => 'Niš',
            'interests' => ['volunteering'],
        ]);
        NewsletterSubscriber::create(['email' => 'n@example.test']);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get($this->url())->assertRedirect($this->url('/login'));
    }

    public function test_admin_can_open_dashboard_and_all_resources(): void
    {
        $this->seedOneOfEach();
        $admin = $this->user(User::ROLE_ADMIN);

        foreach ([
            '', '/posts', '/posts/create', '/activities', '/activities/create', '/programs', '/programs/create',
            '/conferences', '/conferences/create', '/campaigns', '/campaigns/create', '/pages', '/pages/create',
            '/categories', '/team-members', '/partners', '/media-mentions', '/photos',
            '/membership-applications', '/campaign-signatures', '/newsletter-subscribers', '/contact-messages',
            '/users', '/users/create', '/manage-settings',
        ] as $path) {
            $this->actingAs($admin)->get($this->url($path))->assertOk();
        }

        $this->actingAs($admin)->get($this->url('/posts/' . Post::first()->id . '/edit'))->assertOk();
    }

    public function test_viewing_an_application_or_message_marks_it_read(): void
    {
        $this->seedOneOfEach();
        $admin = $this->user(User::ROLE_ADMIN);
        $application = MembershipApplication::first();
        $message = ContactMessage::first();

        $this->actingAs($admin)->get($this->url("/membership-applications/{$application->id}"))
            ->assertOk()->assertSee('Marko Marković');
        $this->actingAs($admin)->get($this->url("/contact-messages/{$message->id}"))->assertOk();

        $this->assertNotNull($application->fresh()->read_at);
        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_editor_manages_content_but_not_users_or_settings(): void
    {
        $editor = $this->user(User::ROLE_EDITOR);

        foreach (['/posts', '/programs', '/conferences', '/membership-applications'] as $path) {
            $this->actingAs($editor)->get($this->url($path))->assertOk();
        }
        $this->actingAs($editor)->get($this->url('/users'))->assertForbidden();
        $this->actingAs($editor)->get($this->url('/manage-settings'))->assertForbidden();
    }

    public function test_author_only_writes_texts_and_activity_reports(): void
    {
        $author = $this->user(User::ROLE_AUTHOR);

        $this->actingAs($author)->get($this->url())->assertOk();
        $this->actingAs($author)->get($this->url('/posts/create'))->assertOk();
        $this->actingAs($author)->get($this->url('/activities'))->assertOk();

        foreach (['/programs', '/conferences', '/membership-applications', '/contact-messages', '/users', '/manage-settings'] as $path) {
            $this->actingAs($author)->get($this->url($path))->assertForbidden();
        }
    }

    public function test_author_cannot_open_someone_elses_text_or_a_published_own_text(): void
    {
        $author = $this->user(User::ROLE_AUTHOR);
        $other = $this->makePost(['user_id' => $this->user(User::ROLE_AUTHOR)->id, 'status' => Post::STATUS_DRAFT]);
        $published = $this->makePost(['user_id' => $author->id]);

        $this->actingAs($author)->get($this->url("/posts/{$other->id}/edit"))->assertNotFound();
        $this->actingAs($author)->get($this->url("/posts/{$published->id}/edit"))->assertForbidden();
    }

    public function test_author_cannot_publish_a_text_only_send_it_for_review(): void
    {
        $author = $this->user(User::ROLE_AUTHOR);
        $form = ['type' => 'blog', 'title' => 'Moj tekst', 'body' => '<p>Tekst</p>'];

        Livewire::actingAs($author)
            ->test(CreatePost::class)
            ->fillForm($form + ['status' => Post::STATUS_PUBLISHED])
            ->call('create')
            ->assertHasFormErrors(['status']);
        $this->assertDatabaseMissing('posts', ['title' => 'Moj tekst']);

        Livewire::actingAs($author)
            ->test(CreatePost::class)
            ->fillForm($form + ['status' => Post::STATUS_REVIEW, 'published_at' => now()->subDay()])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = Post::where('title', 'Moj tekst')->firstOrFail();
        $this->assertSame(Post::STATUS_REVIEW, $post->status);
        $this->assertSame($author->id, $post->user_id);
        $this->assertNull($post->published_at);
    }

    public function test_users_without_a_panel_role_cannot_access_admin(): void
    {
        $this->actingAs($this->user('none'))->get($this->url())->assertForbidden();
    }
}
