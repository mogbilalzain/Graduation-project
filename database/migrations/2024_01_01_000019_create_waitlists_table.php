<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waitlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('term_id')->constrained()->cascadeOnDelete();
            $table->integer('position'); // Position in waitlist
            $table->enum('status', ['waiting', 'enrolled', 'expired', 'removed'])->default('waiting');
            $table->timestamp('notified_at')->nullable();
            $table->timestamp('enrolled_at')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'course_section_id']);
            $table->index(['course_section_id', 'status', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waitlists');
    }
};

