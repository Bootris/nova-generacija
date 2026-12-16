<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Nova Generacija content model on top of the site-core tables.
 *
 * Bilingual convention: every visitor-facing text column exists twice —
 * `title` (Serbian, Latin script, required) and `title_en` (English, optional;
 * the site falls back to Serbian when it is empty). See App\Models\Concerns\HasTranslations.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_en')->nullable()->after('name');
        });

        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_en')->nullable();
            $table->string('slug')->unique();
            $table->string('icon')->default('spark');
            $table->text('summary')->nullable();
            $table->text('summary_en')->nullable();
            $table->longText('description')->nullable();
            $table->longText('description_en')->nullable();
            $table->text('target_group')->nullable();
            $table->text('target_group_en')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->json('gallery')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('visible')->default(true);
            $table->boolean('show_on_home')->default(true);
            $table->timestamps();
        });

        // Posts become the publications model: analysis, policy and blog share
        // one table and one editorial workflow (draft → review → published).
        Schema::table('posts', function (Blueprint $table) {
            $table->string('type')->default('blog')->after('id')->index();
            $table->string('title_en')->nullable()->after('title');
            $table->text('excerpt_en')->nullable()->after('excerpt');
            $table->longText('body_en')->nullable()->after('body');
            $table->foreignId('program_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
            $table->string('image_alt')->nullable()->after('featured_image');
            $table->string('attachment')->nullable()->after('image_alt');
            $table->text('editor_note')->nullable()->after('status');
            $table->string('seo_title_en')->nullable()->after('seo_title');
            $table->string('seo_description_en', 500)->nullable()->after('seo_description');
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_en')->nullable();
            $table->string('slug')->unique();
            $table->string('kind')->default('workshop');
            $table->date('happened_on');
            $table->string('location')->nullable();
            $table->longText('body')->nullable();
            $table->longText('body_en')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('image_alt')->nullable();
            $table->json('gallery')->nullable();
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('draft');
            $table->text('editor_note')->nullable();
            $table->timestamps();
            $table->index(['status', 'happened_on']);
        });

        // Forum: one row per conference edition (held or announced).
        Schema::create('conferences', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_en')->nullable();
            $table->string('slug')->unique();
            $table->string('edition')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->string('venue')->nullable();
            $table->string('city')->nullable();
            $table->text('summary')->nullable();
            $table->text('summary_en')->nullable();
            $table->longText('body')->nullable();
            $table->longText('body_en')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('image_alt')->nullable();
            $table->json('agenda')->nullable();
            $table->json('speakers')->nullable();
            $table->json('gallery')->nullable();
            $table->string('video_url')->nullable();
            $table->string('registration_url')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('role_en')->nullable();
            $table->text('bio')->nullable();
            $table->text('bio_en')->nullable();
            $table->string('photo')->nullable();
            $table->string('group')->default('team');
            $table->string('email')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('visible')->default(true);
            $table->timestamps();
        });

        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('url')->nullable();
            $table->string('kind')->default('organization');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('visible')->default(true);
            $table->timestamps();
        });

        Schema::create('media_mentions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('outlet');
            $table->date('published_on');
            $table->string('url');
            $table->string('language', 2)->default('sr');
            $table->boolean('show_on_home')->default(true);
            $table->timestamps();
        });

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_en')->nullable();
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->text('summary_en')->nullable();
            $table->longText('body')->nullable();
            $table->longText('body_en')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->boolean('collect_signatures')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('signature_goal')->nullable();
            $table->string('status')->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('campaign_signatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('email');
            $table->string('phone')->nullable();
            $table->text('reason')->nullable();
            $table->string('source')->default('web');
            $table->timestamps();
            $table->unique(['campaign_id', 'email']);
        });

        Schema::create('membership_applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->unsignedTinyInteger('age');
            $table->string('city');
            $table->json('interests')->nullable();
            $table->text('message')->nullable();
            $table->boolean('parental_consent')->default(false);
            $table->string('locale', 2)->default('sr');
            $table->string('status')->default('new');
            $table->text('admin_note')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('locale', 2)->default('sr');
            $table->string('token', 64)->unique();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('alt');
            $table->string('alt_en')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('visible')->default(true);
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_en')->nullable();
            $table->string('slug')->unique();
            $table->longText('body')->nullable();
            $table->longText('body_en')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
        Schema::dropIfExists('photos');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('membership_applications');
        Schema::dropIfExists('campaign_signatures');
        Schema::dropIfExists('campaigns');
        Schema::dropIfExists('media_mentions');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('conferences');
        Schema::dropIfExists('activities');

        Schema::table('posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('program_id');
            $table->dropColumn([
                'type', 'title_en', 'excerpt_en', 'body_en', 'image_alt', 'attachment',
                'editor_note', 'seo_title_en', 'seo_description_en',
            ]);
        });

        Schema::dropIfExists('programs');

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('name_en');
        });
    }
};
