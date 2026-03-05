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
       Schema::create('letter_logs', function (Blueprint $table) {
    $table->id();

    $table->foreignId('employee_id')->constrained();

    $table->date('letter_date');

    $table->enum('language',['Hindi','English','Bilingual','Regional']);

    $table->string('subject')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letter_logs');
    }
};
