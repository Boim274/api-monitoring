<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlarmLog;
use Illuminate\Http\Request;

class AlarmLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AlarmLog::with('alarm.sensor');

        if ($request->alarm_id) {
            $query->where('alarm_id', $request->alarm_id);
        }

        if ($request->trigger_type) {
            $query->where('trigger_type', $request->trigger_type);
        }

        return response()->json(
            $query->latest('triggered_at')->paginate(20)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'alarm_id'     => 'required|exists:alarms,id',
            'value'        => 'required|numeric',
            'trigger_type' => 'required|in:low,high',
            'message'      => 'nullable|string',
        ]);

        $data['triggered_at'] = now();

        $log = AlarmLog::create($data);

        return response()->json($log->load('alarm.sensor'), 201);
    }

    public function show(AlarmLog $alarmLog)
    {
        return response()->json(
            $alarmLog->load('alarm.sensor')
        );
    }

    public function update(Request $request, AlarmLog $alarmLog)
    {
        $data = $request->validate([
            'value'        => 'numeric',
            'trigger_type' => 'in:low,high',
            'message'      => 'nullable|string',
            'acknowledged' => 'boolean',
            'acknowledged_by' => 'nullable|exists:users,id'
        ]);

        if (isset($data['acknowledged']) && $data['acknowledged']) {
            $data['acknowledged_at'] = now();
        }

        $alarmLog->update($data);

        return response()->json($alarmLog->load('alarm.sensor'));
    }

    public function destroy(AlarmLog $alarmLog)
    {
        $alarmLog->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
