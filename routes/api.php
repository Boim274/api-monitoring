<?php

use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\AlarmController;
use App\Http\Controllers\Api\AlarmLogController;
use App\Http\Controllers\Api\AreaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\MonitoringController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SensorController;
use App\Http\Controllers\Api\SensorLogController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('users', AuthController::class);
    // Area
    Route::apiResource('areas',AreaController ::class);
    // Category
    Route::apiResource('categories', CategoryController::class);
    // Device
    Route::apiResource('devices', DeviceController::class);
    // Sensor
    Route::apiResource('sensors', SensorController::class);
    Route::get('/devices/{id}/sensors', [SensorController::class, 'byDevice']);
    Route::post('/sensors/mqtt', [SensorController::class, 'updateFromMqtt']);


    // Alarm
    Route::apiResource('alarms', AlarmController::class);
    // Alarm Log
    Route::apiResource('alarm-logs', AlarmLogController::class)
         ->only(['index','show']);
    //  dashboard
    Route::get('/dashboard/summary', [DashboardController::class, 'summary']);
    Route::get('/dashboard/overview', [DashboardController::class, 'overview']);
    // Route GET untuk monitoring
    Route::get('/monitoring', [MonitoringController::class, 'index']);

    // report
    Route::get('/reports/devices', [ReportController::class, 'allDevicesReport']);
    Route::get('/reports/devices/{id}', [ReportController::class, 'deviceReport']);

    // sensor log
    Route::apiResource('sensor-logs', SensorLogController::class)
    ->only(['index','show']);

    //  activity log
    Route::apiResource('activity-logs', ActivityLogController::class)
    ->only(['index','show']);

});




