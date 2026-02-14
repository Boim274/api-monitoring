<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sensor;
use App\Models\SensorLog;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $filterAreaId = $request->query('area_id');
        $filterSensorId = $request->query('sensor_id');

        $sensorsQuery = Sensor::with('device.area')
            ->where('is_active', true);

        if ($filterAreaId) {
            $sensorsQuery->whereHas('device.area', fn($q) => $q->where('id', $filterAreaId));
        }

        if ($filterSensorId) {
            $sensorsQuery->where('id', $filterSensorId);
        }

        $sensors = $sensorsQuery->get();

        $dataByArea = [];

        foreach ($sensors as $sensor) {
            $sensorArea = $sensor->device->area ?? null;
            $sensorAreaId = $sensorArea->id ?? 0;
            $sensorAreaName = $sensorArea->area_name ?? 'Unknown';
            $sensorName = $sensor->sensor_name;

            $logs = SensorLog::where('sensor_id', $sensor->id)
                ->orderBy('created_at', 'asc')
                ->get(['created_at', 'value', 'x', 'y', 'z', 'type', 'message']);

            // fallback jika logs kosong
            if ($logs->isEmpty()) {
                $logs = collect([
                    (object)[
                        'created_at' => now(),
                        'value' => null,
                        'x' => 0,
                        'y' => 0,
                        'z' => 0,
                        'type' => null,
                        'message' => null,
                    ]
                ]);
            }

            $dataByArea[$sensorAreaId]['area_name'] = $sensorAreaName;
            $dataByArea[$sensorAreaId]['sensors'][$sensorName] = $logs->map(fn($log) => [
                'time' => $log->created_at ? $log->created_at->format('H:i') : null,
                'value' => $log->value ?? 0,
                'x' => $log->x ?? 0,
                'y' => $log->y ?? 0,
                'z' => $log->z ?? 0,
                'status' => $this->dynamicStatus($log),
                'message' => $log->message ?? '',
            ])->toArray();
        }

        return response()->json($dataByArea);
    }

    private function dynamicStatus($log)
    {
        // Jika value > 0 → running
        if ($log->value !== null && $log->value > 0) {
            return 'running';
        }

        // Jika type faulted → alarm
        $type = strtolower($log->type ?? '');
        if (in_array($type, ['faulted', '2'])) {
            return 'alarm';
        }

        // Jika type stopped → 0
        if ($type === 'stopped' || $type === '0') {
            return '0';
        }

        // Offline (no data / null) → keluar dari MQTT
        return 'offline';
    }
    private function normalizeStatus($type, $value)
    {
        $status = strtolower($type ?? '');
        if (in_array($status, ['running', '1'])) return 'running';
        if (in_array($status, ['stopped', '0'])) return 'stopped';
        if (in_array($status, ['faulted', '2', 'alarm'])) return 'faulted';
        if (empty($status) && $value === null) return 'offline';
        return 'offline';
    }


}
