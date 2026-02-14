<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Sensor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SensorController extends Controller
{
    public function index()
    {
        $sensors = Sensor::with('device')->latest()->get();

        return response()->json([
            'message' => 'List sensors',
            'data'    => $sensors
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_id'   => 'required|exists:devices,id',
            'sensor_name' => 'required|string|max:100',
            'category'    => [
                'required',
                'in:temperature,humidity,pressure,vibration',
                Rule::unique('sensors')->where(fn ($q) => $q->where('device_id', $request->device_id))
            ],
            'unit'        => 'nullable|string|max:50',
            'mqtt_topic'  => 'required|string|max:255|unique:sensors,mqtt_topic',
            'is_active'   => 'boolean'
        ]);

        $sensor = Sensor::create($validated);

        ActivityLog::create([
            'user_id'    => $request->user()->id,
            'action'     => 'create',
            'model_type' => Sensor::class,
            'model_id'   => $sensor->id,
            'new_data'   => $sensor->toArray(),
        ]);

        return response()->json([
            'message' => 'Sensor created',
            'data'    => $sensor->load('device')
        ], 201);
    }

    public function show(Sensor $sensor)
    {
        return response()->json([
            'message' => 'Detail sensor',
            'data'    => $sensor->load('device')
        ]);
    }

    public function update(Request $request, Sensor $sensor)
    {
        $validated = $request->validate([
            'device_id'   => 'sometimes|exists:devices,id',
            'sensor_name' => 'sometimes|string|max:100',
            'category'    => [
                'sometimes',
                'in:temperature,humidity,pressure,vibration',
                Rule::unique('sensors')
                    ->where(fn ($q) => $q->where('device_id', $request->device_id ?? $sensor->device_id))
                    ->ignore($sensor->id)
            ],
            'unit'        => 'nullable|string|max:50',
            'mqtt_topic'  => 'sometimes|string|max:255|unique:sensors,mqtt_topic,' . $sensor->id,
            'is_active'   => 'boolean'
        ]);

        if (empty($validated)) {
            return response()->json([
                'message' => 'Tidak ada data yang diupdate'
            ], 422);
        }

        $oldData = $sensor->toArray();
        $sensor->update($validated);
        $sensor->refresh();

        ActivityLog::create([
            'user_id'    => $request->user()->id,
            'action'     => 'update',
            'model_type' => Sensor::class,
            'model_id'   => $sensor->id,
            'old_data'   => $oldData,
            'new_data'   => $sensor->toArray(),
        ]);

        return response()->json([
            'message' => 'Sensor updated',
            'data'    => $sensor->load('device')
        ]);
    }

    public function destroy(Request $request, Sensor $sensor)
    {
        $oldData = $sensor->toArray();
        $sensor->delete();

        ActivityLog::create([
            'user_id'    => $request->user()->id,
            'action'     => 'delete',
            'model_type' => Sensor::class,
            'model_id'   => $sensor->id,
            'old_data'   => $oldData,
        ]);

        return response()->json([
            'message' => 'Sensor deleted'
        ]);
    }

    public function byDevice($deviceId)
    {
        $sensors = Sensor::where('device_id', $deviceId)
            ->where('is_active', true)
            ->select('id', 'sensor_name', 'unit', 'category', 'status')
            ->orderBy('sensor_name')
            ->get();

        return response()->json([
            'message' => 'Sensors by device',
            'data'    => $sensors
        ]);
    }

    /**
     * Update sensor status & logs from MQTT payload
     * Payload example:
     * {
     *   "topic": "device/be1",
     *   "sensors": {
     *       "temperature": 28.82,
     *       "humidity": 40.5,
     *       "vibration": {"x":0.136,"y":0.635,"z":0.267},
     *       "pressure": 102.88
     *   },
     *   "connected": true,
     *   "alarm": false
     * }
     */
    public function updateFromMqtt(Request $request)
    {
        $validated = $request->validate([
            'topic'     => 'required|string',
            'sensors'   => 'required|array',
            'connected' => 'required|boolean',
            'alarm'     => 'nullable|boolean'
        ]);

        $alarm = $validated['alarm'] ?? false;
        $connected = $validated['connected'];

        $sensors = Sensor::where('mqtt_topic', $validated['topic'])->get();
        if ($sensors->isEmpty()) {
            return response()->json(['message' => 'Sensor not found'], 404);
        }

        foreach ($sensors as $sensor) {
            $category = $sensor->category;
            $value = $validated['sensors'][$category] ?? null;

            $status = 'stopped';
            if (!$connected) {
                $status = 'offline';
            } elseif ($alarm) {
                $status = 'alarm';
            } elseif ($category === 'vibration' && is_array($value) && max($value) > 0) {
                $status = 'running';
            } elseif (is_numeric($value) && $value > 0) {
                $status = 'running';
            }

            $sensor->update([
                'status'       => $status,
                'last_seen_at' => now(),
            ]);

            $sensor->logs()->create([
                'type'    => 'data',
                'status'  => $status,
                'value'   => is_numeric($value) ? $value : null,
                'x'       => $value['x'] ?? null,
                'y'       => $value['y'] ?? null,
                'z'       => $value['z'] ?? null,
                'message' => $alarm ? 'Alarm triggered' : null,
                'logged_at' => now(),
            ]);
        }

        // Update device status berdasarkan semua sensor
        $device = $sensors->first()->device;
        $deviceStatus = $device->sensors->pluck('status')->reduce(function($carry, $item) {
            return match(true) {
                $item == 'alarm' => 'alarm',
                $item == 'faulted' => 'faulted',
                $item == 'running' => $carry != 'faulted' && $carry != 'alarm' ? 'running' : $carry,
                $item == 'stopped' => $carry == 'offline' ? 'stopped' : $carry,
                $item == 'offline' => $carry,
                default => $carry
            };
        }, 'offline');

        $device->update(['status' => $deviceStatus]);

        return response()->json([
            'message' => 'Sensors updated from MQTT',
            'device'  => $device->fresh()->load('sensors')
        ]);
    }
}
