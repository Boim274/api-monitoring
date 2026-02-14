<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class DeviceController extends Controller
{
    public function index()
    {
        return response()->json(
            Device::with(['category','area','sensors'])->latest()->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_name' => 'required|string|unique:devices',
            'category_id' => 'required|exists:categories,id',
            'device_description' => 'nullable|string',
            'serial_number' => 'required|string|unique:devices',
            'area_id' => 'required|exists:areas,id',
        ]);

        $validated['mqtt_topic'] = 'device/' . strtolower(str_replace(' ', '_', $validated['device_name']));
        $device = Device::create($validated);

        $category = strtolower($device->category->category_name);
        $unit = match($category) {
            'vibration' => 'mm/s',
            'pressure' => 'bar',
            'temperature' => '°C',
            default => null
        };

        // buat sensor default
        $device->sensors()->create([
            'sensor_name' => $device->device_name,
            'category' => $category,
            'unit' => $unit,
            'mqtt_topic' => $device->mqtt_topic,
            'status' => 'offline',
            'is_active' => true,
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'create',
            'model_type' => 'Device',
            'model_id' => $device->id,
            'new_data' => $device->toArray(),
        ]);

        return response()->json([
            'message' => 'Device + sensor created',
            'data' => $device->load(['category','area','sensors'])
        ], 201);
    }

    public function show(Device $device)
    {
        return response()->json(
            $device->load(['category','area','sensors'])
        );
    }

    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'device_name' => 'sometimes|string|unique:devices,device_name,' . $device->id,
            'category_id' => 'sometimes|exists:categories,id',
            'device_description' => 'nullable|string',
            'serial_number' => 'sometimes|string|unique:devices,serial_number,' . $device->id,
            'area_id' => 'sometimes|exists:areas,id',
        ]);

        $oldData = $device->toArray();
        $device->update($validated);

        // sync sensor jika device_name/category berubah
        if (isset($validated['device_name']) || isset($validated['category_id'])) {
            $category = strtolower($device->category->category_name);
            $unit = match($category) {
                'vibration' => 'mm/s',
                'pressure' => 'bar',
                'temperature' => '°C',
                default => null
            };

            $device->sensors()->update([
                'sensor_name' => $device->device_name,
                'category' => $category,
                'unit' => $unit,
                'mqtt_topic' => $device->mqtt_topic,
            ]);
        }

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'update',
            'model_type' => 'Device',
            'model_id' => $device->id,
            'old_data' => $oldData,
            'new_data' => $device->toArray(),
        ]);

        return response()->json([
            'message' => 'Device berhasil diupdate',
            'data' => $device->fresh()->load(['category','area','sensors'])
        ]);
    }

    public function destroy(Request $request, Device $device)
    {
        $device->delete();

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete',
            'model_type' => 'Device',
            'model_id' => $device->id,
        ]);

        return response()->json([
            'message' => 'Device berhasil dihapus'
        ]);
    }
}
