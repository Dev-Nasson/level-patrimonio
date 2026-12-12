<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\AreaAsPolo;
use App\Models\Polo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AreaPorPoloController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:area.view')->only(['index', 'show']);
        $this->middleware('permission:area.create')->only('store');
        $this->middleware('permission:area.edit')->only('update');
        $this->middleware('permission:area.delete')->only('destroy');
    }

    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'vinculos' => AreaAsPolo::with(['area:id,name', 'polo:id,name'])
                    ->whereHas('area', fn ($query) => $query->whereNull('areas.deleted_at'))
                    ->whereHas('polo', fn ($query) => $query->whereNull('polos.deleted_at'))
                    ->orderByDesc('id')
                    ->get(),
                'areas' => Area::where('status', 'Active')->orderBy('name')->get(['id', 'name']),
                'polos' => Polo::where('status', 'Active')->orderBy('name')->get(['id', 'name']),
            ]);
        }

        return view('pages.area-por-polo.index');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validated($request);
        $vinculo = AreaAsPolo::withTrashed()
            ->where('area_id', $validated['area_id'])
            ->where('polo_id', $validated['polo_id'])
            ->first();

        if ($vinculo?->trashed()) {
            $vinculo->restore();
            $vinculo->update(['status' => $validated['status']]);
        } else {
            $vinculo = AreaAsPolo::create($validated);
        }

        return response()->json([
            'message' => 'Área vinculada ao polo com sucesso!',
            'data' => $vinculo->load(['area:id,name', 'polo:id,name']),
        ], 201);
    }

    public function show(AreaAsPolo $areasPorPolo): JsonResponse
    {
        return response()->json([
            'data' => $areasPorPolo->load(['area:id,name', 'polo:id,name']),
        ]);
    }

    public function update(Request $request, AreaAsPolo $areasPorPolo): JsonResponse
    {
        $areasPorPolo->update($this->validated($request, $areasPorPolo));

        return response()->json([
            'message' => 'Vínculo atualizado com sucesso!',
            'data' => $areasPorPolo->load(['area:id,name', 'polo:id,name']),
        ]);
    }

    public function destroy(AreaAsPolo $areasPorPolo): JsonResponse
    {
        $areasPorPolo->delete();

        return response()->json(['message' => 'Vínculo eliminado com sucesso.']);
    }

    private function validated(Request $request, ?AreaAsPolo $vinculo = null): array
    {
        return $request->validate([
            'area_id' => [
                'required',
                'integer',
                Rule::exists('areas', 'id')->whereNull('deleted_at'),
                Rule::unique('area_as_polos')->where(
                    fn ($query) => $query->where('polo_id', $request->input('polo_id'))
                )->withoutTrashed()->ignore($vinculo?->id),
            ],
            'polo_id' => ['required', 'integer', Rule::exists('polos', 'id')->whereNull('deleted_at')],
            'status' => ['required', Rule::in(['Active', 'Block'])],
        ]);
    }
}
