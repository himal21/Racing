<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('tournament_name');
            $table->unsignedBigInteger('category_id');
            $table->string('venue')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('entry_fee', 8, 2)->default(0);
            $table->integer('total_laps')->default(1);
            $table->text('tournament_rules')->nullable();
            $table->string('status')->default('Upcoming'); // Upcoming, Ongoing, Completed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
