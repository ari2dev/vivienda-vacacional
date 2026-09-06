<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->unsignedTinyInteger('guest_number')->nullable()->after('reservation_id');
            $table->index(['reservation_id', 'guest_number']);
        });

        DB::table('guests')->whereNull('guest_number')->update(['guest_number' => 1]);
    }

    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropIndex(['reservation_id', 'guest_number']);
            $table->dropColumn('guest_number');
        });
    }
};
