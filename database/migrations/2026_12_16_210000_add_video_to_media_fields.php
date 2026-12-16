<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * An uploaded video can stand in for the main photo of a text, an activity
 * report or a campaign. The photo stays: it is the poster while the video
 * loads and the image shared on social networks.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', fn (Blueprint $table) => $table->string('featured_video')->nullable()->after('featured_image'));
        Schema::table('activities', fn (Blueprint $table) => $table->string('featured_video')->nullable()->after('featured_image'));
        Schema::table('campaigns', fn (Blueprint $table) => $table->string('video')->nullable()->after('image'));
    }

    public function down(): void
    {
        Schema::table('posts', fn (Blueprint $table) => $table->dropColumn('featured_video'));
        Schema::table('activities', fn (Blueprint $table) => $table->dropColumn('featured_video'));
        Schema::table('campaigns', fn (Blueprint $table) => $table->dropColumn('video'));
    }
};
