<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// RESERVED — Translations module (not built in Phase 1)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('language_id')->constrained('languages')->cascadeOnDelete();
            $table->string('translatable_type'); // morphable model type
            $table->unsignedBigInteger('translatable_id');
            $table->string('field'); // e.g. title, description
            $table->longText('value')->nullable();
            $table->index(['translatable_type', 'translatable_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('translations');
    }
};
