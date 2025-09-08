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
        Schema::create('booking_reservations', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('bookable_user_id')->index();
            $table->unsignedInteger('bookable_id');
            $table->string('bookable_type');
            $table->timestamp('from')->index();
            $table->timestamp('to');
            $table->integer('duration');
            $table->integer('status')->default(0)->index();
            $table->json('details');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_reservations');
    }
};
