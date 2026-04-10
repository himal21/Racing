<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('race_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tournament_id');
            $table->string('race_title');
            $table->date('race_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('track_name')->nullable();
            $table->string('round_type')->default('Final'); // Qualifier, Semi-Final, Final
            $table->string('status')->default('Scheduled');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('race_schedules');
    }
};
