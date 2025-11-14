<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('term_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['enrolled', 'dropped', 'withdrawn', 'completed'])->default('enrolled');
            $table->decimal('grade', 5, 2)->nullable(); // Numeric grade
            $table->string('letter_grade', 2)->nullable(); // A, A-, B+, etc.
            $table->decimal('grade_points', 3, 2)->nullable(); // For GPA calculation (4.0 scale)
            $table->date('enrollment_date');
            $table->date('drop_date')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'course_section_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};

