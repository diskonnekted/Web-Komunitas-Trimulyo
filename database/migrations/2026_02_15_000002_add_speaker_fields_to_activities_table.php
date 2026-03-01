<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->string('speaker_name')->nullable()->after('organizer');
            $table->string('speaker_institution')->nullable()->after('speaker_name');
            $table->string('speaker_expertise')->nullable()->after('speaker_institution');
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn(['speaker_name', 'speaker_institution', 'speaker_expertise']);
        });
    }
};

