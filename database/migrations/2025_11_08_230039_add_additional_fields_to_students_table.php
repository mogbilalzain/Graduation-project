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
        Schema::table('students', function (Blueprint $table) {
            // Academic info
            $table->foreignId('admission_term_id')->nullable()->after('admission_year')->constrained('terms')->nullOnDelete();
            $table->date('expected_graduation_date')->nullable()->after('graduation_date');
            $table->integer('current_semester')->default(1)->after('admission_year');
            $table->enum('academic_standing', [
                'deans_list',
                'good_standing',
                'acceptable',
                'probation',
                'suspension'
            ])->default('good_standing')->after('status');
            
            // Documents
            $table->string('photo_path')->nullable()->after('full_name');
            $table->string('id_document_path')->nullable()->after('photo_path');
            
            // Emergency contact
            $table->string('emergency_contact_name')->nullable()->after('id_document_path');
            $table->string('emergency_contact_relationship')->nullable()->after('emergency_contact_name');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_relationship');
            $table->string('emergency_contact_email')->nullable()->after('emergency_contact_phone');
            
            // Communication preferences
            $table->json('notification_preferences')->nullable()->after('emergency_contact_email');
            $table->enum('preferred_language', ['ar', 'en'])->default('ar')->after('notification_preferences');
            
            // Profile completion
            $table->boolean('profile_completed')->default(false)->after('preferred_language');
            $table->timestamp('profile_completed_at')->nullable()->after('profile_completed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['admission_term_id']);
            $table->dropColumn([
                'admission_term_id',
                'expected_graduation_date',
                'current_semester',
                'academic_standing',
                'photo_path',
                'id_document_path',
                'emergency_contact_name',
                'emergency_contact_relationship',
                'emergency_contact_phone',
                'emergency_contact_email',
                'notification_preferences',
                'preferred_language',
                'profile_completed',
                'profile_completed_at',
            ]);
        });
    }
};
