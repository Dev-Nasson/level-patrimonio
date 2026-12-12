<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function __construct(){
        
        $this->middleware('permission:area.view')->only(['index', 'show']);
        $this->middleware('permission:area.create')->only(['store', 'create']);
        $this->middleware('permission:area.edit')->only(['update', 'edit']);
        $this->middleware('permission:area.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $areas = Area::orderByDesc('id')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'areas' => $areas,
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
            'name' => 'required|string|max:255',
            'status' => 'required|string|in:Active,Block',
        ]);

        $area = Area::create($validated);

        return response()->json([
            'message' => 'Área criada com sucesso!',
            'data' => $area,
        ], 201);
    }

    public function show(Area $area): JsonResponse
    {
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
            'name' => 'required|string|max:255',
            'status' => 'required|string|in:Active,Block',
        ]);

        $area->update($validated);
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
