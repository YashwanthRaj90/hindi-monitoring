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
        Schema::create('monthly_letter_stats', function (Blueprint $table) {
    $table->id();

    $table->string('month_year');

    $table->integer('total_letters');
    $table->integer('hindi_letters');
    $table->integer('bilingual_letters');
    $table->integer('region_letters');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_letter_stats');
    }
};
