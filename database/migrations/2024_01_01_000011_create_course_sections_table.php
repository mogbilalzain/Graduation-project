<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('term_id')->constrained()->cascadeOnDelete();
            $table->foreignId('faculty_id')->nullable()->constrained('faculty')->nullOnDelete();
            $table->string('section_number');
            $table->integer('capacity')->default(30);
            $table->integer('enrolled_count')->default(0);
            $table->string('room')->nullable();
            $table->string('schedule')->nullable(); // JSON or text describing meeting times
            $table->enum('delivery_mode', ['in_person', 'online', 'hybrid'])->default('in_person');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['course_id', 'term_id', 'section_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_sections');
    }
};

