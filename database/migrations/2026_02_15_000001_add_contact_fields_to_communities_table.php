<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('communities', function (Blueprint $table) {
            $table->foreignId('contact_user_id')->nullable()->constrained('users')->nullOnDelete()->after('category');
            $table->string('contact_phone')->nullable()->after('contact_user_id');
        });
    }

    public function down(): void
    {
        Schema::table('communities', function (Blueprint $table) {
            $table->dropForeign(['contact_user_id']);
            $table->dropColumn(['contact_user_id', 'contact_phone']);
        });
    }
};
