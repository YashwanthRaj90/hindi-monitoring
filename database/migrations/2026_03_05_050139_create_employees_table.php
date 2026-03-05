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
        Schema::create('employees', function (Blueprint $table) {
    $table->id();
    $table->string('emp_id')->unique();

    $table->string('name_english');
    $table->string('name_hindi')->nullable();

    $table->foreignId('designation_id')->constrained();

    $table->date('date_of_birth')->nullable();

    $table->string('highest_education')->nullable();
    $table->string('highest_hindi_qualification')->nullable();

    $table->foreignId('knowledge_level_id')->nullable()->constrained();
    $table->foreignId('department_id')->nullable()->constrained();
    $table->enum('knowledge_source',['Self','Training','Academic','Other'])->nullable();

    $table->enum('status',['Working','Retired','On Leave','Extension'])->default('Working');

    $table->enum('category',['Gazetted','Non-Gazetted']);
    
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
