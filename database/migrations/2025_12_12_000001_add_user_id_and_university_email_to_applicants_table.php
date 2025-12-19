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
        Schema::table('applicants', function (Blueprint $table) {
            // Add user_id to link approved applicant to their user account
            $table->foreignId('user_id')->nullable()->after('form_template_id')
                  ->constrained('users')->nullOnDelete();
            
            // Add student_id to link approved applicant to their student record
            $table->foreignId('student_id')->nullable()->after('user_id')
                  ->constrained('students')->nullOnDelete();
            
            // Store the generated university email
            $table->string('university_email')->nullable()->unique()->after('email');
            
            // Add index for faster lookups
            $table->index(['status', 'submitted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['student_id']);
            $table->dropColumn(['user_id', 'student_id', 'university_email']);
            $table->dropIndex(['status', 'submitted_at']);
        });
    }
};
