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
        Schema::create('user_booking_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id')->index();
            $table->timestamp('active_from');
            $table->timestamp('active_until');
            $table->integer('buffer_between_bookings');
            $table->integer('buffer_next_booking');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_booking_schedules');
    }
};
