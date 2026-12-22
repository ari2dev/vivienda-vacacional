<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendar_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('source');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->timestamps();
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->timestamp('confirmed_at')->nullable();
        });

        DB::table('reservations')
            ->where(fn ($query) => $query->whereNull('notes')->orWhere('notes', 'not like', '%Solicitud recibida desde la web.%'))
            ->update(['confirmed_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn('confirmed_at');
        });

        Schema::dropIfExists('calendar_blocks');
    }
};
