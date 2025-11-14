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
        Schema::table('student_term_records', function (Blueprint $table) {
            // Rename existing columns to match new naming convention
            $table->renameColumn('term_credits_earned', 'credits_earned');
            $table->renameColumn('term_credits_attempted', 'credits_attempted');
            
            // Add cumulative GPA tracking
            $table->decimal('cumulative_gpa', 4, 2)->default(0.00)->after('term_gpa');
            
            // Add academic standing
            $table->enum('academic_standing', [
                'deans_list',
                'good_standing',
                'acceptable',
                'probation',
                'suspension'
            ])->default('good_standing')->after('cumulative_gpa');
            
            // Add enrollment status
            $table->enum('enrollment_status', ['active', 'withdrawn', 'completed'])->default('active')->after('academic_standing');
            $table->date('enrollment_date')->nullable()->after('enrollment_status');
            $table->date('completion_date')->nullable()->after('enrollment_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_term_records', function (Blueprint $table) {
            $table->renameColumn('credits_earned', 'term_credits_earned');
            $table->renameColumn('credits_attempted', 'term_credits_attempted');
            $table->dropColumn([
                'cumulative_gpa',
                'academic_standing',
                'enrollment_status',
                'enrollment_date',
                'completion_date',
            ]);
        });
    }
};
