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
        Schema::create('sensors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('sensor_name');
            $table->enum('category', ['temperature','humidity','pressure','vibration']);
            $table->string('unit')->nullable();
            $table->string('mqtt_topic')->nullable(); // tambahkan ini
            $table->enum('status', ['running','stopped','faulted','offline'])->default('offline');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
            $table->unique(['device_id', 'category']);
            $table->index(['device_id', 'status']);
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensors');
    }
};
