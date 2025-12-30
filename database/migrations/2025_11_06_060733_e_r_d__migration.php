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
        Schema::create('User_Types', function (Blueprint $table) {
            $table->id('user_type_id');
            $table->softDeletes();
            $table->string('user_type', 50);
            $table->timestamps();
        });

        Schema::create('Rooms', function (Blueprint $table) {
            $table->id('room_id');
            $table->softDeletes();
            $table->string('room_name', 100);
             $table->integer('capacity');
            $table->timestamps();
        });

        Schema::create('Schedules', function (Blueprint $table) {
            $table->id('schedule_id');
            $table->softDeletes();
            $table->foreignId('room_id')->constrained;
            $table->date('day');
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
        });
        Schema::create('Reservations', function (Blueprint $table) {
            $table->id('reservation_id');
            $table->softDeletes();
            $table->foreignId('user_id')->constrained;
            $table->date('reservation_date');
            $table->foreignId('schedule_id')->constrained;
            $table->enum('status', ['approved', 'cancelled', 'denied']);
            $table->dateTime('cancelled_at');
            $table->string('cancellation_reason', 300);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
