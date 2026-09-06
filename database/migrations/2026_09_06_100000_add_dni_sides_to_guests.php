<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->string('dni_photo_front_path')->nullable()->after('dni_photo_path');
            $table->string('dni_photo_back_path')->nullable()->after('dni_photo_front_path');
        });
    }

    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn(['dni_photo_front_path', 'dni_photo_back_path']);
        });
    }
};
