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
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();

            // link to student
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();

            // link to placement (VERY IMPORTANT)
            $table->foreignId('placement_id')->constrained('placements')->cascadeOnDelete();

            // daily record date
            $table->date('log_date');

            // what student did
            $table->string('activity_title');

            $table->text('description');

            // challenges faced
            $table->text('challenges')->nullable();

            // what was learned
            $table->text('lessons_learned')->nullable();

            // status (optional approval by supervisor)
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logbooks');
    }
};
