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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // frontend-facing string id, e.g. "58784"
            $table->string('city', 60);
            $table->unsignedInteger('price');
            $table->unsignedInteger('beds')->default(0);
            $table->unsignedInteger('baths')->default(0);
            $table->unsignedInteger('sqft')->default(0);
            $table->string('address', 120);
            $table->string('available', 30)->nullable();
            $table->text('image_url');
            $table->json('images'); // array of image URLs
            $table->text('listing_url')->nullable();
            $table->string('status', 20)->default('Available'); // Available | Coming Soon
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
