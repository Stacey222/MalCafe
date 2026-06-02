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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reservation_code')->nullable()->unique();
            $table->string('name');
            $table->string('phone');
            $table->date('reservation_date')->index();
            $table->time('reservation_time')->index();
            $table->unsignedSmallInteger('guest_count');
            $table->enum('seating_area', ['indoor', 'outdoor'])->index();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'approved', 'cancelled', 'completed'])->default('pending')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
