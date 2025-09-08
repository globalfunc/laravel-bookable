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
        Schema::create('user_booking_schedule_day_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_schedule_day_id')
            ->constrained(table: 'user_booking_schedule_days')
            ->onDelete('cascade');
            $table->time('slot', precision: 0);
            $table->unique(['booking_schedule_day_id', 'slot']);
            $table->boolean('is_active')->default(false)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_booking_schedule_day_slots');
    }
};
