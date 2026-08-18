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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            // who is being evaluated
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();

            // from which placement
            $table->foreignId('placement_id')->constrained('placements')->cascadeOnDelete();

            // evaluator (supervisor)
            $table->foreignId('supervisor_id')->constrained('supervisors')->cascadeOnDelete();

            // scores (grading system)
            $table->integer('attendance_score')->default(0);
            $table->integer('punctuality_score')->default(0);
            $table->integer('performance_score')->default(0);
            $table->integer('communication_score')->default(0);

            // total score (can be calculated or stored)
            $table->integer('total_score')->default(0);

            // remarks
            $table->text('comments')->nullable();

            // final result
            $table->enum('result', ['pass', 'fail', 'pending'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
