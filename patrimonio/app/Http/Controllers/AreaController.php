<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Polo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:area.view')->only(['index', 'show']);
        $this->middleware('permission:area.create')->only(['store', 'create']);
        $this->middleware('permission:area.edit')->only(['update', 'edit']);
        $this->middleware('permission:area.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $areas = Area::with('polo:id,name')
            ->orderBy('created_at', 'desc')
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'areas' => $areas,
                'polos' => Polo::orderBy('name')->get(['id', 'name']),
            ]);
        }

        return view('pages.area.index');
    }

    public function create()
    {
        //
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'polo_id' => 'required|integer|exists:polos,id',
            'name' => 'required|string|max:255',
            'status' => 'required|string|in:Active,Block',
        ]);

        $area = Area::create($validated);
        $area->load('polo:id,name');

        return response()->json([
            'message' => 'Área criada com sucesso!',
            'data' => $area,
        ], 201);
    }

    public function show(Area $area): JsonResponse
    {
        $area->load('polo:id,name');

        return response()->json([
            'data' => $area,
        ]);
    }

    public function edit(Area $area)
    {
        //
    }

    public function update(Request $request, Area $area): JsonResponse
    {
        $validated = $request->validate([
            'polo_id' => 'required|integer|exists:polos,id',
            'name' => 'required|string|max:255',
            'status' => 'required|string|in:Active,Block',
        ]);

        $area->update($validated);
        $area->load('polo:id,name');

        return response()->json([
            'message' => 'Área atualizada com sucesso!',
            'data' => $area,
        ]);
    }

    public function destroy(Area $area): JsonResponse
    {
        $area->delete();

        return response()->json([
            'message' => 'Área eliminada com sucesso',
        ]);
    }
}
