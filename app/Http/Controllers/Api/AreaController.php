<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $areas = Area::with('admin')->paginate($perPage);
        return response()->json($areas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'area_code'     => 'required|string|unique:areas,area_code',
            'area_name'     => 'required|string|unique:areas,area_name',
            'area_location' => 'required|string',
            'status'        => 'required|in:active,inactive',
        ]);

        $validated['admin_id'] = $request->user()->id;

        if ($validated['status'] === 'active') {
            $validated['date_active'] = now()->toDateString();
        }

        $area = Area::create($validated);

        ActivityLog::create([
            'user_id'    => $request->user()->id,
            'action'     => 'create',
            'model_type' => Area::class,
            'model_id'   => $area->id,
            'new_data'   => $area->toArray(),
        ]);

        return response()->json([
            'message' => 'Area berhasil dibuat',
            'data'    => $area->load('admin')
        ], 201);
    }


    /**
     * Display the specified resource.
     */
    public function show(Area $area)
    {
        return response()->json(
            $area->load('admin')
        );
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Area $area)
    {
        $validated = $request->validate([
            'area_code'     => 'sometimes|string|unique:areas,area_code,' . $area->id,
            'area_name'     => 'sometimes|string|unique:areas,area_name,' . $area->id,
            'area_location' => 'sometimes|string',
            'status'        => 'sometimes|in:active,inactive',
        ]);

        if (
            isset($validated['status']) &&
            $validated['status'] === 'active' &&
            $area->date_active === null
        ) {
            $validated['date_active'] = now()->toDateString();
        }

        if (empty($validated)) {
            return response()->json([
                'message' => 'Tidak ada data yang diupdate'
            ], 422);
        }

        $oldData = $area->toArray();

        $area->update($validated);
        $area->refresh();

        ActivityLog::create([
            'user_id'    => $request->user()->id,
            'action'     => 'update',
            'model_type' => Area::class,
            'model_id'   => $area->id,
            'old_data'   => $oldData,
            'new_data'   => $area->toArray(),
        ]);

        return response()->json([
            'message' => 'Area berhasil diupdate',
            'data'    => $area->load('admin')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Area $area)
    {
        $oldData = $area->toArray();

        $area->delete();

        ActivityLog::create([
            'user_id'    => $request->user()->id,
            'action'     => 'delete',
            'model_type' => Area::class,
            'model_id'   => $area->id,
            'old_data'   => $oldData,
        ]);

        return response()->json([
            'message' => 'Area berhasil dihapus'
        ]);
    }
}
