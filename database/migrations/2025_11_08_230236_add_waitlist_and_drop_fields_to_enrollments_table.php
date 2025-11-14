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
        Schema::table('enrollments', function (Blueprint $table) {
            // Drop course functionality
            $table->text('dropped_reason')->nullable()->after('status');
            $table->timestamp('dropped_at')->nullable()->after('dropped_reason');
            
            // Override by registrar
            $table->foreignId('override_by')->nullable()->after('dropped_at')->constrained('users')->nullOnDelete();
            $table->text('override_reason')->nullable()->after('override_by');
            $table->timestamp('override_at')->nullable()->after('override_reason');
            
            // Waitlist to enrollment conversion tracking
            $table->foreignId('waitlist_id')->nullable()->after('override_at')->constrained('waitlists')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['override_by']);
            $table->dropForeign(['waitlist_id']);
            $table->dropColumn([
                'dropped_reason',
                'dropped_at',
                'override_by',
                'override_reason',
                'override_at',
                'waitlist_id',
            ]);
        });
    }
};
