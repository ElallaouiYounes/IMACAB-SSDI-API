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
        Schema::create('incident_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_category_id')->constrained('incident_categories')->cascadeOnDelete();
            $table->string('key')->unique();
            $table->string('icon');
            $table->enum('priority',['low','medium','high','critical'])->default('medium');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_items');
    }
};
