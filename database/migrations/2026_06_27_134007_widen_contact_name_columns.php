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
        // Widen name columns so the API's validation cap (255) is non-binding,
        // matching the frontend (Modal.tsx) which enforces no maximum on names.
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->string('first_name', 255)->change();
            $table->string('last_name', 255)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->string('first_name', 120)->change();
            $table->string('last_name', 120)->change();
        });
    }
};
