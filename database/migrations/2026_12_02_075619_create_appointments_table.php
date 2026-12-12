<?php
/*
 * Author: Tan Jia Xin
 * Module: Appointment Booking Management
 * Design Pattern: Adapter Pattern
 */
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('availability_slot_id')
                ->constrained('availability_slots')
                ->restrictOnDelete();

            $table->text('purpose');

            $table->string('status')->default('booked');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};