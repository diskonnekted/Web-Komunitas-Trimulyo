<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('slug')->unique()->after('title');
            $table->text('excerpt')->nullable()->after('slug');
            $table->string('category')->default('PENGUMUMAN')->after('content');
            $table->string('author')->default('Admin')->after('category');
            $table->integer('views')->default(0)->after('author');
            $table->boolean('is_published')->default(true)->after('views');
            $table->timestamp('published_at')->nullable()->after('is_published');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['slug', 'excerpt', 'category', 'author', 'views', 'is_published', 'published_at']);
        });
    }
};
