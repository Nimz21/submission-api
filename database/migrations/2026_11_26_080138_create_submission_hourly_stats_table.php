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
    
            Schema::create('submission_hourly_stats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('form_id')->constrained()->cascadeOnDelete();
                $table->dateTime('hour_start');
                $table->unsignedBigInteger('total_submissions')->default(0);
                $table->timestamps();

                $table->unique(['form_id', 'hour_start']);
            });
     }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submission_hourly_stats');
    }
};
