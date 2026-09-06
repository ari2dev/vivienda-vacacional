<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('guest_name')->nullable();
            $table->string('guest_email')->nullable();
            $table->string('source')->default('direct');
            $table->date('check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->unsignedTinyInteger('guests_count')->default(1);
            $table->text('notes')->nullable();
            $table->uuid('guest_token')->unique()->nullable();
        });

        Schema::table('guests', function (Blueprint $table) {
            $table->foreignId('reservation_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('full_name')->nullable();
            $table->string('email')->nullable();
            $table->string('dni')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropForeign(['reservation_id']);
            $table->dropColumn(['reservation_id', 'full_name', 'email', 'dni']);
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->dropUnique(['guest_token']);
            $table->dropColumn(['guest_name', 'guest_email', 'source', 'check_in', 'check_out', 'guests_count', 'notes', 'guest_token']);
        });
    }
};
