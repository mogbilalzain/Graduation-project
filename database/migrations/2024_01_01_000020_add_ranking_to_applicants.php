<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->decimal('entrance_test_score', 5, 2)->nullable()->after('high_school_gpa');
            $table->decimal('ranking_score', 5, 2)->nullable()->after('entrance_test_score');
            $table->integer('rank_position')->nullable()->after('ranking_score');
        });
    }

    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropColumn(['entrance_test_score', 'ranking_score', 'rank_position']);
        });
    }
};

