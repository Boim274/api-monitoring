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
        Schema::create('alarms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sensor_id')->constrained()->cascadeOnDelete();
            $table->decimal('low_value', 10, 3)->nullable();
            $table->decimal('high_value', 10, 3)->nullable();
            $table->string('low_text')->nullable();
            $table->string('high_text')->nullable();
            $table->enum('severity', ['warning', 'critical'])->default('warning');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique('sensor_id');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alarms');
    }
};
