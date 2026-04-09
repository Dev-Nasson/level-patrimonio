<?php

namespace App\Http\Controllers;

use App\Models\Polo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PoloController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:polo.view')->only(['index', 'show']);
        $this->middleware('permission:polo.create')->only(['store', 'create']);
        $this->middleware('permission:polo.edit')->only(['update', 'edit']);
        $this->middleware('permission:polo.delete')->only(['destroy']);
    }
public function index(Request $request)
    {

        $polos = Polo::orderBy('created_at', 'desc')->get();

        if ($request->expectsJson()) {
            return response()->json($polos);
        }

        return view('pages.polo.index', compact('polos'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'status' => 'required|string',
        ]);

        $polo = Polo::create($validated);

        return response()->json([
            'message' => 'Polo criado com sucesso!',
            'data'    => $polo
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Polo $polo)
    {
        return view('pages.polo.show', compact('polo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Polo $polo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Polo $polo): JsonResponse
{
    $validated = $request->validate([
        'name'   => 'required|string|max:255',
        'status' => 'required|string',
    ]);

    $polo->update($validated);
    return response()->json([
        'message' => 'Polo atualizado com sucesso!',
        'data'    => $polo
    ]);
}

    /**
     * Remove the specified resource from storage.
     */public function destroy(Polo $polo): JsonResponse
{
    $polo->delete();
    return response()->json([
        'message' => 'Polo eliminado com sucesso'
    ]);
}

}
