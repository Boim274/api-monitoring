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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('device_name')->unique();
            $table->foreignId('category_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->foreignId('area_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->string('serial_number')->unique();
            // 1 device = 1 topic (bundle sensor)
            $table->string('mqtt_topic')->unique();
            $table->text('device_description')->nullable();
            $table->date('date_active')->nullable();
            // status ini hasil agregasi sensor (bukan manual input)
            $table->enum('status', [
                'running',
                'stopped',
                'faulted',
                'offline'
            ])->default('offline');
            $table->boolean('is_active')->default(true);
            // optional tapi bagus untuk monitoring
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
            // indexing untuk performa dashboard
            $table->index(['area_id', 'status']);
            $table->index('category_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
