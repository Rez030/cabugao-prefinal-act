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
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('room_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('guest_name')->nullable();
            $table->integer('guest_count')->nullable();
            $table->string('status')->default('reserved');
            $table->text('special_requests')->nullable();
            $table->string('id_image')->nullable();
            $table->string('reservation_code', 20)->nullable()->unique();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('guest');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['room_id']);
            $table->dropColumn(['room_id', 'guest_name', 'guest_count', 'status', 'special_requests', 'id_image', 'reservation_code']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
