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
        Schema::create('graduation_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('application_number')->unique();
            $table->date('application_date');
            $table->date('expected_graduation_date')->nullable();
            
            // Ceremony preferences
            $table->enum('ceremony_attendance', ['yes', 'no', 'undecided'])->default('undecided');
            $table->integer('number_of_guests')->default(0);
            $table->string('cap_gown_size')->nullable();
            $table->text('special_accommodations')->nullable();
            $table->boolean('photography_package')->default(false);
            
            // Post-graduation plans
            $table->enum('employment_status', ['employed', 'seeking', 'continuing_education', 'other'])->nullable();
            $table->string('company_name')->nullable();
            $table->string('position')->nullable();
            $table->date('employment_start_date')->nullable();
            $table->string('continuing_institution')->nullable();
            $table->string('continuing_program')->nullable();
            
            // Alumni info
            $table->string('preferred_email')->nullable();
            $table->string('preferred_phone')->nullable();
            $table->string('linkedin_profile')->nullable();
            $table->boolean('join_alumni_association')->default(false);
            $table->boolean('volunteer_mentorship')->default(false);
            
            // Exit survey
            $table->json('exit_survey_responses')->nullable();
            
            // Status and processing
            $table->enum('status', ['draft', 'submitted', 'under_review', 'approved', 'rejected'])->default('draft');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            
            // Fees
            $table->decimal('total_fees', 10, 2)->default(0);
            $table->boolean('fees_paid')->default(false);
            $table->timestamp('fees_paid_at')->nullable();
            
            $table->timestamps();
            
            $table->index(['student_id', 'status']);
            $table->index('application_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('graduation_applications');
    }
};
