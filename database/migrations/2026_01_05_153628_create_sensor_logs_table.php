<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat tabel baru kalau belum ada
        if (!Schema::hasTable('sensor_logs')) {
            Schema::create('sensor_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sensor_id')->constrained()->cascadeOnDelete();
                $table->enum('type', ['data', 'alarm', 'status'])->default('data');
                $table->enum('status', ['running', 'stopped', 'faulted', 'offline', 'alarm'])->nullable();
                $table->boolean('is_alarm')->default(false); // << tambahan
                $table->string('message')->nullable();
                $table->double('value', 10, 3)->nullable();
                $table->double('x', 10, 3)->nullable();
                $table->double('y', 10, 3)->nullable();
                $table->double('z', 10, 3)->nullable();
                $table->timestamp('logged_at')->nullable();
                $table->timestamps();
                $table->index(['sensor_id', 'created_at']);
                $table->index('type');
                $table->index('status');
            });
        }
    }

    public function down(): void
    {
        // Drop tabel jika rollback
        Schema::dropIfExists('sensor_logs');
    }
};
