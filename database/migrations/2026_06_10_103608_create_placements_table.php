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
        Schema::create('placements', function (Blueprint $table) {
            $table->id();

                        // student assigned
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();

            // field place
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();

            // field supervisor
            $table->foreignId('supervisor_id')->nullable()->constrained('supervisors')->nullOnDelete();

            // placement dates
            $table->date('start_date');
            $table->date('end_date');

            // placement status
            $table->enum('status', [
                'pending',
                'active',
                'completed',
                'terminated'
            ])->default('pending');

            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('placements');
    }
};
