<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('city'); $table->text('description')->nullable();
            $table->string('website_url')->nullable(); $table->json('social_links')->nullable();
            $table->string('google_listing_url')->nullable(); $table->text('identity_notes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('businesses'); }
};
