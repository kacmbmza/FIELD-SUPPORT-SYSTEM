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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            // link to users table
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // academic structure links
            $table->foreignId('college_id')->constrained('colleges')->cascadeOnDelete();

            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();

            $table->foreignId('programme_id')->constrained('programmes')->cascadeOnDelete();

            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();

            // student details
            $table->string('registration_number')->unique();
            $table->integer('year_of_study');

            $table->enum('status', ['active', 'suspended', 'graduated'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
