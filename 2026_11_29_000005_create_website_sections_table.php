<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('website_sections', function (Blueprint $table) {
            $table->id(); $table->foreignId('website_id')->constrained()->cascadeOnDelete();
            $table->string('section_key'); $table->string('heading')->nullable(); $table->longText('content')->nullable();
            $table->unsignedInteger('sort_order')->default(0); $table->boolean('is_visible')->default(true);
            $table->timestamps(); $table->unique(['website_id', 'section_key']);
        });
    }
    public function down(): void { Schema::dropIfExists('website_sections'); }
};
