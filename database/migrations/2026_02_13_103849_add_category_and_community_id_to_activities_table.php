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
        Schema::table('activities', function (Blueprint $table) {
            $table->string('category')->default('LAINNYA')->after('description');
            $table->string('organizer')->nullable()->after('category');
            $table->foreignId('community_id')->nullable()->constrained()->nullOnDelete()->after('organizer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropForeign(['community_id']);
            $table->dropColumn(['category', 'organizer', 'community_id']);
        });
    }
};
