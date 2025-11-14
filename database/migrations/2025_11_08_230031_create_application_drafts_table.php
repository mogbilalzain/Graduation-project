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
        Schema::create('application_drafts', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->json('form_data'); // Store all form fields as JSON
            $table->integer('current_step')->default(1); // Which step user is on (1-4)
            $table->timestamp('expires_at'); // Auto-delete after 30 days
            $table->timestamps();
            
            $table->index(['email', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_drafts');
    }
};
