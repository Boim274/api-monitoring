<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlarmLog;
use App\Models\Area;
use App\Models\Device;
use App\Models\Sensor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function summary()
    {
        $totalDevices = Device::count();
        $totalSensors = Sensor::count();
        $totalAreas   = Area::count();

        $running  = Device::where('status', 'running')->count();
        $stopped  = Device::where('status', 'stopped')->count();
        $faulted  = Device::where('status', 'faulted')->count();
        $offline  = Device::where('status', 'offline')->count();

        $alarms = AlarmLog::latest()->take(5)->get();

        return response()->json([
            'areas' => $totalAreas,
            'devices' => [
                'total'   => $totalDevices,
                'running' => $running,
                'stopped' => $stopped,
                'faulted' => $faulted,
                'offline' => $offline,
            ],
            'sensors' => $totalSensors,
            'recent_alarms' => $alarms,
        ]);
    }

    public function overview()
    {
        $areas = Area::with('devices')->get();

        $result = $areas->map(function ($area) {
            return [
                'area_name' => $area->area_name,
                'total'   => $area->devices->count(),
                'running' => $area->devices->where('status', 'running')->count(),
                'stopped' => $area->devices->where('status', 'stopped')->count(),
                'faulted' => $area->devices->where('status', 'faulted')->count(),
                'offline' => $area->devices->where('status', 'offline')->count(),
            ];
        });

        return response()->json($result);
    }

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
}
