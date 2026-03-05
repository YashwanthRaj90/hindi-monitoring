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
        Schema::create('sanctioned_posts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('designation_id')->constrained();

    $table->integer('sanctioned_count');
    $table->integer('in_position_count');

    $table->enum('category',['Gazetted','Non-Gazetted']);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sanctioned_posts');
    }
};
