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
        Schema::create('form_templates', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // "استمارة القبول 2025"
            $table->string('slug')->unique(); // "admission-2025"
            $table->boolean('is_active')->default(false);
            $table->json('config')->nullable(); // تعريف الحقول والـ validation
            $table->text('description')->nullable();
            $table->text('instructions')->nullable(); // تعليمات ملء الاستمارة
            $table->date('start_date')->nullable(); // تاريخ بداية التسجيل
            $table->date('end_date')->nullable(); // تاريخ نهاية التسجيل
            $table->integer('max_submissions')->nullable(); // حد أقصى للطلبات
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_templates');
    }
};
