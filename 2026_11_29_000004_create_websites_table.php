<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('websites', function (Blueprint $table) {
            $table->id(); $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('title'); $table->string('slug')->unique(); $table->string('status')->default('draft');
            $table->string('theme')->default('clean'); $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable(); $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('websites'); }
};
