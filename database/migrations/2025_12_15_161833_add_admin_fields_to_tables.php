<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Update USERS table
        Schema::table('users', function (Blueprint $table) {
            // Check if column exists before adding to avoid errors
            if (!Schema::hasColumn('users', 'usertype')) {
                $table->string('usertype')->default('user'); // 'user' or 'admin'
            }
            
            if (!Schema::hasColumn('users', 'id_number')) {
                $table->string('id_number')->nullable();
            }
        });

        // 2. Update BOOKINGS table
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'status')) {
                $table->string('status')->default('accepted'); // 'accepted', 'cancelled', 'ongoing'
            }
        });
    }

    public function down()
    {
        // Reverse the changes if needed
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['usertype', 'id_number']);
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};