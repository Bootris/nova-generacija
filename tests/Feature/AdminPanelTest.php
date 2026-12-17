<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Widgets\Overview;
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
use App\Models\Setting;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
            'title' => 'Analiza', 'body' => '<p>x</p>',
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
            '/campaigns', '/campaigns/create', '/pages', '/pages/create',
            '/categories', '/team-members', '/partners', '/media-mentions', '/photos',
            '/membership-applications', '/campaign-signatures', '/newsletter-subscribers', '/contact-messages',
            '/users', '/users/create', '/manage-settings',
        ] as $path) {
            $this->actingAs($admin)->get($this->url($path))->assertOk();
        }

        $this->actingAs($admin)->get($this->url('/posts/' . Post::first()->id . '/edit'))->assertOk();
    }

    public function test_forum_module_is_hidden_while_the_forum_is_switched_off(): void
    {
        $admin = $this->user(User::ROLE_ADMIN);

        $this->actingAs($admin)->get($this->url('/conferences'))->assertForbidden();
        $this->actingAs($admin)->get($this->url())->assertOk()->assertDontSee('Forum (konferencije)');

        config(['site.features.forum' => true]);
        $this->actingAs($admin)->get($this->url('/conferences'))->assertOk();
        $this->actingAs($admin)->get($this->url('/conferences/create'))->assertOk();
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

        foreach (['/posts', '/programs', '/campaigns', '/membership-applications'] as $path) {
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
        $form = ['title' => 'Moj tekst', 'body' => '<p>Tekst</p>'];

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

    public function test_privacy_and_cookie_pages_cannot_be_deleted_but_other_pages_can(): void
    {
        $admin = $this->user(User::ROLE_ADMIN);
        $privacy = Page::create(['title' => 'Politika privatnosti', 'slug' => 'politika-privatnosti', 'body' => '<p>x</p>']);
        $cookies = Page::create(['title' => 'Politika kolačića', 'slug' => 'politika-kolacica', 'body' => '<p>x</p>']);
        $statute = Page::create(['title' => 'Statut', 'slug' => 'statut', 'body' => '<p>x</p>']);

        foreach ([$privacy, $cookies] as $page) {
            Livewire::actingAs($admin)->test(EditPage::class, ['record' => $page->getRouteKey()])
                ->assertActionHidden(DeleteAction::class);
            Livewire::actingAs($admin)->test(ListPages::class)
                ->assertTableActionHidden(DeleteAction::class, $page);
        }

        Livewire::actingAs($admin)->test(EditPage::class, ['record' => $statute->getRouteKey()])
            ->callAction(DeleteAction::class);

        $this->assertModelMissing($statute);
        $this->assertModelExists($privacy);
        $this->assertModelExists($cookies);
    }

    public function test_every_role_can_read_the_guide(): void
    {
        foreach ([User::ROLE_ADMIN, User::ROLE_EDITOR, User::ROLE_AUTHOR] as $role) {
            $this->actingAs($this->user($role))->get($this->url('/uputstvo'))
                ->assertOk()
                ->assertSee('Za početak: prijava i uloge')
                ->assertSee('Video u pozadini');
        }
    }

    public function test_a_video_can_be_uploaded_instead_of_a_photo(): void
    {
        Storage::fake('public');

        Livewire::actingAs($this->user(User::ROLE_EDITOR))
            ->test(CreatePost::class)
            ->fillForm([
                'title' => 'Tekst sa videom', 'body' => '<p>Tekst</p>', 'status' => Post::STATUS_DRAFT,
                'featured_video' => UploadedFile::fake()->create('klip.mp4', 2048, 'video/mp4'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $path = Post::where('title', 'Tekst sa videom')->value('featured_video');
        $this->assertStringStartsWith('posts/video/', $path);
        Storage::disk('public')->assertExists($path);

        Livewire::actingAs($this->user(User::ROLE_EDITOR))
            ->test(CreatePost::class)
            ->fillForm([
                'title' => 'Pogrešan fajl', 'body' => '<p>Tekst</p>', 'status' => Post::STATUS_DRAFT,
                'featured_video' => UploadedFile::fake()->create('dokument.pdf', 100, 'application/pdf'),
            ])
            ->call('create')
            ->assertHasFormErrors(['featured_video']);
    }

    public function test_admin_sets_the_hero_layout_effect_and_rotating_messages(): void
    {
        Livewire::actingAs($this->user(User::ROLE_ADMIN))
            ->test(ManageSettings::class)
            ->assertSchemaStateSet(['hero_layout' => 'split', 'hero_effect' => true], 'form')
            ->fillForm([
                'site_name' => 'Nova Generacija', 'hero_title' => 'Glavna poruka',
                'hero_layout' => 'full', 'hero_effect' => false,
                'hero_messages' => [['text' => 'Druga poruka', 'text_en' => 'Second message']],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('full', Setting::get('hero_layout'));
        $this->assertFalse((bool) Setting::get('hero_effect'));
        $this->assertSame('Druga poruka', Setting::get('hero_messages')[0]['text']);
    }

    public function test_nobody_can_delete_their_own_account(): void
    {
        $admin = $this->user(User::ROLE_ADMIN);
        $other = $this->user(User::ROLE_EDITOR);

        Livewire::actingAs($admin)->test(EditUser::class, ['record' => $admin->getRouteKey()])
            ->assertActionHidden(DeleteAction::class);
        Livewire::actingAs($admin)->test(EditUser::class, ['record' => $other->getRouteKey()])
            ->assertActionVisible(DeleteAction::class);

        Livewire::actingAs($admin)->test(ListUsers::class)
            ->assertTableActionHidden(DeleteAction::class, $admin)
            ->callTableBulkAction(DeleteBulkAction::class, [$admin, $other]);

        $this->assertModelExists($admin);
        $this->assertModelMissing($other);
    }

    public function test_users_can_reset_a_forgotten_password_and_edit_their_profile(): void
    {
        $this->get($this->url('/login'))->assertOk()->assertSee($this->url('/password-reset/request'), false);
        $this->get($this->url('/password-reset/request'))->assertOk();

        $this->actingAs($this->user(User::ROLE_AUTHOR))->get($this->url('/profile'))->assertOk();
    }

    public function test_view_button_opens_a_preview_while_a_text_is_not_live(): void
    {
        $draft = $this->makePost(['status' => Post::STATUS_DRAFT, 'published_at' => null]);
        $scheduled = $this->makePost(['title' => 'Zakazano', 'published_at' => now()->addWeek()]);
        $live = $this->makePost(['title' => 'Objavljeno']);

        $this->assertStringContainsString('signature=', $draft->adminViewUrl());
        $this->assertStringContainsString('signature=', $scheduled->adminViewUrl());
        $this->assertSame($live->url('sr'), $live->adminViewUrl());
    }

    public function test_dashboard_counts_texts_and_activity_reports_this_month(): void
    {
        $this->makePost();
        Activity::create(['title' => 'Radionica', 'kind' => 'workshop', 'happened_on' => now(), 'status' => 'published']);

        Livewire::actingAs($this->user(User::ROLE_EDITOR))->test(Overview::class)
            ->assertSee('1 + 1')
            ->assertSee('Tekstova: 1, izveštaja: 1');
    }

    public function test_users_without_a_panel_role_cannot_access_admin(): void
    {
        $this->actingAs($this->user('none'))->get($this->url())->assertForbidden();
    }
}
