<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('student_id')->unique();
            $table->string('national_id')->unique();
            $table->string('full_name');
            $table->date('enrollment_date');
            $table->date('graduation_date')->nullable();
            $table->integer('admission_year');
            $table->enum('status', ['active', 'graduated', 'suspended', 'withdrawn'])->default('active');
            $table->decimal('cumulative_gpa', 3, 2)->default(0.00);
            $table->integer('total_credits_earned')->default(0);
            $table->integer('total_credits_attempted')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

