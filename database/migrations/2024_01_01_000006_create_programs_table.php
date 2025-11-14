<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->enum('degree_type', ['bachelor', 'master', 'phd', 'diploma']);
            $table->integer('duration_years')->default(4);
            $table->integer('total_credits_required');
            $table->decimal('min_gpa', 3, 2)->default(2.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};

