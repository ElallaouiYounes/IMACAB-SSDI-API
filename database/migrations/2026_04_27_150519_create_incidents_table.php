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
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            $table->foreignId('employee_id')->constrained('employees')->restrictOnDelete();
            $table->foreignId('risk_type_id')->nullable()->constrained('risk_types')->nullOnDelete();
            $table->foreignId('incident_item_id')->nullable()->constrained('incident_items')->nullOnDelete();
            $table->foreignId('zone_id')->nullable()->constrained('zones')->nullOnDelete();
            $table->foreignId('assigned_to_admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status',['in_progress','cancelled','closed'])->default('in_progress');

            $table->text('custom_risk_description')->nullable();
            $table->text('custom_incident_description')->nullable();
            $table->text('custom_zone_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
