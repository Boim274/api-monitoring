<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Alarm;
use Illuminate\Http\Request;

class AlarmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Alarm::with('sensor')->latest()->paginate(10)
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'sensor_id'  => 'required|exists:sensors,id',
            'low_value'  => 'nullable|numeric',
            'high_value' => 'nullable|numeric',
            'low_text'   => 'nullable|string',
            'high_text'  => 'nullable|string',
            'is_active'  => 'boolean',
        ]);

        $low  = $data['low_value'] ?? null;
        $high = $data['high_value'] ?? null;

        if ($low !== null && $high !== null && $low >= $high) {
            return response()->json(['message' => 'low_value must be less than high_value'], 422);
        }

        $alarm = Alarm::updateOrCreate(
            ['sensor_id' => $data['sensor_id']],
            [
                'low_value'  => $data['low_value'] ?? null,
                'high_value' => $data['high_value'] ?? null,
                'low_text'   => $data['low_text'] ?? null,
                'high_text'  => $data['high_text'] ?? null,
                'is_active'  => $data['is_active'] ?? false,
            ]
        );

        // Activity Log
        ActivityLog::create([
            'user_id'    => $request->user()->id,
            'action'     => 'create',
            'model_type' => Alarm::class,
            'model_id'   => $alarm->id,
            'new_data'   => $alarm->toArray(),
        ]);

        return response()->json([
            'message' => 'Alarm saved',
            'data' => $alarm->load('sensor')
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(Alarm $alarm)
    {
        return response()->json(
            $alarm->load(['sensor','logs'])
        );
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alarm $alarm)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alarm $alarm)
    {
        $data = $request->validate([
            'low_value'  => 'nullable|numeric',
            'high_value' => 'nullable|numeric',
            'low_text'   => 'nullable|string',
            'high_text'  => 'nullable|string',
            'is_active'  => 'boolean',
        ]);

        $low  = $data['low_value'] ?? $alarm->low_value;
        $high = $data['high_value'] ?? $alarm->high_value;

        if ($low !== null && $high !== null && $low >= $high) {
            return response()->json(['message' => 'low_value must be less than high_value'], 422);
        }

        $oldData = $alarm->toArray();

        $alarm->update([
            'low_value'  => $data['low_value'] ?? $alarm->low_value,
            'high_value' => $data['high_value'] ?? $alarm->high_value,
            'low_text'   => $data['low_text'] ?? $alarm->low_text,
            'high_text'  => $data['high_text'] ?? $alarm->high_text,
            'is_active'  => $data['is_active'] ?? $alarm->is_active,
        ]);

        // Activity Log
        ActivityLog::create([
            'user_id'    => $request->user()->id,
            'action'     => 'update',
            'model_type' => Alarm::class,
            'model_id'   => $alarm->id,
            'old_data'   => $oldData,
            'new_data'   => $alarm->toArray(),
        ]);

        return response()->json([
            'message' => 'Alarm updated',
            'data' => $alarm->load('sensor')
        ]);
    }

    public function destroy(Request $request, Alarm $alarm)
    {
        $oldData = $alarm->toArray();

        $alarm->delete();

        // Activity Log
        ActivityLog::create([
            'user_id'    => $request->user()->id,
            'action'     => 'delete',
            'model_type' => Alarm::class,
            'model_id'   => $alarm->id,
            'old_data'   => $oldData,
        ]);

        return response()->json(['message' => 'Alarm deleted']);
    }
}
