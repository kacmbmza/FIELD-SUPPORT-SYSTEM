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
        Schema::create('supervisors', function (Blueprint $table) {
            $table->id();
            // link to users table
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // link to organization (field place)
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();

            // supervisor details
            $table->string('position')->nullable(); 
            // mfano: HR Manager, IT Officer, Nurse etc

            $table->string('department')->nullable();

            $table->string('phone')->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supervisors');
    }
};
