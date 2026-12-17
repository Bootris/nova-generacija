<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** The join form asks for less: the town is optional now (name, email, age and consent stay required). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_applications', fn (Blueprint $table) => $table->string('city')->nullable()->change());
    }

    public function down(): void
    {
        DB::table('membership_applications')->whereNull('city')->update(['city' => '']);
        Schema::table('membership_applications', fn (Blueprint $table) => $table->string('city')->nullable(false)->change());
    }
};
