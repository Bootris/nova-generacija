<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Analyses and policy papers stop being separate sections: they become blog
 * categories (docs/SPEC.md, decisions of 16 Dec 2026). `down()` restores each
 * text's type from its category.
 */
return new class extends Migration
{
    /** Old post type → blog category. */
    private const CATEGORIES = [
        'analysis' => ['slug' => 'analize', 'name' => 'Analize', 'name_en' => 'Analysis'],
        'policy' => ['slug' => 'javne-politike', 'name' => 'Javne politike', 'name_en' => 'Policy'],
    ];

    public function up(): void
    {
        foreach (self::CATEGORIES as $type => $category) {
            $id = $this->categoryId($category);

            DB::table('posts')->where('type', $type)->update(['category_id' => $id]);
        }

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropColumn('type');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('type')->default('blog')->after('id')->index();
        });

        foreach (self::CATEGORIES as $type => $category) {
            $id = DB::table('categories')->where('slug', $category['slug'])->value('id');

            if ($id) {
                DB::table('posts')->where('category_id', $id)->update(['type' => $type]);
            }
        }
    }

    private function categoryId(array $category): int
    {
        $id = DB::table('categories')->where('slug', $category['slug'])->value('id');

        if ($id) {
            return $id;
        }

        return DB::table('categories')->insertGetId($category + ['created_at' => now(), 'updated_at' => now()]);
    }
};
