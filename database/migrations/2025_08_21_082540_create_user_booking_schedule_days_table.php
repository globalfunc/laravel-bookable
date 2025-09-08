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
        Schema::create('user_booking_schedule_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_schedule_id')
            ->constrained(table: 'user_booking_schedules')
            ->onDelete('cascade');
            $table->string('day');
            $table->boolean('is_active')->default(false)->index();
            $table->timestamps();

            $table->unique(['booking_schedule_id', 'day']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_booking_schedule_days');
    }
};
