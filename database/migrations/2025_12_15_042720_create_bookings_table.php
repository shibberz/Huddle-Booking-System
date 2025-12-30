<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Run the migrations.
    public function up(): void
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Who booked it?
        $table->string('room_name'); // 'Viewing Room' or 'Discussion Room'
        $table->date('booking_date'); // YYYY-MM-DD
        $table->string('time_slot');  // e.g., '09:00 AM - 10:00 AM'
        $table->timestamps();
    });
}

    //Reverse the migrations.
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
