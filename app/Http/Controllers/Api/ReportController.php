<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function allDevicesReport(Request $request)
    {
        $start = $request->query('start');
        $end = $request->query('end');

        $devices = Device::with(['sensors.logs' => function($q) use ($start, $end) {
            $q->whereBetween('created_at', [$start, $end])->orderBy('created_at');
        }])->get();

        $report = $devices->map(function($device) {
            $deviceReport = [];
            foreach ($device->sensors as $sensor) {
                $stats = [
                    'running' => 0,
                    'stopped' => 0,
                    'offline' => 0,
                    'faulted' => 0,
                    'alarms' => 0
                ];

                $logs = $sensor->logs;
                for ($i = 0; $i < count($logs) - 1; $i++) {
                    $duration = strtotime($logs[$i+1]->created_at) - strtotime($logs[$i]->created_at);
                    if(isset($stats[$logs[$i]->type])){
                        $stats[$logs[$i]->type] += $duration;
                    }
                    if ($logs[$i]->is_alarm) $stats['alarms']++;
                }

                $total = $stats['running'] + $stats['stopped'] + $stats['offline'] + $stats['faulted'];
                $stats['uptime_percent'] = $total ? round($stats['running'] / $total * 100, 2) : 0;

                $deviceReport[] = [
                    'sensor_name' => $sensor->sensor_name,
                    'stats' => $stats
                ];
            }

            return [
                'device_id' => $device->id,
                'device_name' => $device->device_name,
                'report' => $deviceReport
            ];
        });

        return response()->json([
            'message' => 'All devices report',
            'data' => $report
        ]);
    }

    public function deviceReport(Request $request, $id)
{
    $start = $request->query('start');
    $end = $request->query('end');

    $device = Device::with(['sensors.logs' => function($q) use ($start, $end) {
        $q->whereBetween('created_at', [$start, $end])->orderBy('created_at');
    }])->find($id);

    if (!$device) {
        return response()->json(['message' => 'Device not found'], 404);
    }

    $report = $device->sensors->map(function($sensor) {
        $stats = [
            'running' => 0,
            'stopped' => 0,
            'offline' => 0,
            'faulted' => 0,
            'alarms' => 0
        ];

        $logs = $sensor->logs;
        for ($i = 0; $i < count($logs) - 1; $i++) {
            $duration = strtotime($logs[$i+1]->created_at) - strtotime($logs[$i]->created_at);
            if (isset($stats[$logs[$i]->type])) {
                $stats[$logs[$i]->type] += $duration;
            }
            if ($logs[$i]->is_alarm) $stats['alarms']++;
        }

        $total = $stats['running'] + $stats['stopped'] + $stats['offline'] + $stats['faulted'];
        $stats['uptime_percent'] = $total ? round($stats['running'] / $total * 100, 2) : 0;

        return [
            'sensor_name' => $sensor->sensor_name,
            'stats' => $stats
        ];
    });

    return response()->json([
        'device' => $device->device_name,
        'report' => $report
    ]);
}


}
