<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, integer, boolean, json
            $table->string('group')->default('general'); // general, admissions, registration, grading
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('settings')->insert([
            [
                'key' => 'max_credits_per_term',
                'value' => '18',
                'type' => 'integer',
                'group' => 'registration',
                'description' => 'Maximum credit hours a student can register per term',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'min_gpa_for_registration',
                'value' => '2.0',
                'type' => 'float',
                'group' => 'registration',
                'description' => 'Minimum GPA required for course registration',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'admission_gpa_weight',
                'value' => '0.7',
                'type' => 'float',
                'group' => 'admissions',
                'description' => 'Weight of high school GPA in admission ranking (0-1)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'admission_test_weight',
                'value' => '0.3',
                'type' => 'float',
                'group' => 'admissions',
                'description' => 'Weight of entrance test in admission ranking (0-1)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'enable_waitlist',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'registration',
                'description' => 'Enable waitlist feature for full courses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'max_document_size_mb',
                'value' => '5',
                'type' => 'integer',
                'group' => 'admissions',
                'description' => 'Maximum document upload size in MB',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

