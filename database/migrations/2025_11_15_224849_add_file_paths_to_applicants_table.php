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
            $table->string('transcript_path')->nullable()->after('personal_statement');
            $table->string('id_document_path')->nullable()->after('transcript_path');
            $table->string('photo_path')->nullable()->after('id_document_path');
            $table->string('certificate_path')->nullable()->after('photo_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropColumn(['transcript_path', 'id_document_path', 'photo_path', 'certificate_path']);
        });
    }
};
