<?php
/*
 * Author: Teoh Shen Nan
 * Module: Lecturer Availability Management
 */
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('availability_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lecturer_id')->constrained('users');
            $table->date('consultation_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location');
            $table->string('status')->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('availability_slots');
    }
};