<?php

namespace App\Http\Controllers;

use App\Models\Modelo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class ModeloController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:modelo.view')->only(['index', 'show']);
        $this->middleware('permission:modelo.create')->only(['store', 'create']);
        $this->middleware('permission:modelo.edit')->only(['update', 'edit']);
        $this->middleware('permission:modelo.delete')->only(['destroy']);
    }
/**
     * Display a listing of the resource.
     */

public function index(Request $request){

    $modelos = Modelo::with('marca')
        ->orderBy('created_at', 'desc')
        ->get();

    if ($request->expectsJson()) {

        return response()->json([
            'modelos' => $modelos,
        ]);
    }

    return view('pages.marcasmodelos.index', compact('modelos'));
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
            'name'     => 'required|string|max:255',
            'marca_id' => ['required', Rule::exists('marcas', 'id')->whereNull('deleted_at')],
            'status'   => 'required|string',
        ]);

        $modelo = Modelo::create($validated);
        $modelo->load('marca');

        return response()->json([
            'message' => 'Modelo criado com sucesso!',
            'data'    => $modelo
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show( $marca_id){
    /**
     * Retorna modelos via AJAX
     */
        $modelos = Modelo::where('marca_id', $marca_id)
                         ->orderBy('name')
                         ->get();
        return response()->json($modelos);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Modelo $categoria)
    {
        //
    }

    public function update(Request $request, Modelo $modelo): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'marca_id' => ['required', Rule::exists('marcas', 'id')->whereNull('deleted_at')],
            'status' => ['required', 'string'],
        ]);

        $modelo->update($validated);

        $modelo->load('marca');

        return response()->json([
            'message' => 'Modelo atualizado com sucesso!',
            'data'    => $modelo
        ]);
    }

    // public function destroy(Modelo $modelo): JsonResponse
    // {
    //     $modelo->delete();

    //     return response()->json([
    //         'message' => 'Modelo eliminado com sucesso'
    //     ]);
    // }

    public function destroy(Modelo $modelo): JsonResponse
{
    try {
        $modelo->delete();

        return response()->json([
            'message' => 'Modelo eliminado com sucesso'
        ], 200);

    } catch (QueryException $e) {

        // MySQL FK constraint (Cannot delete or update a parent row)
        if (($e->errorInfo[1] ?? null) == 1451) {
            return response()->json([
                'message' => 'Não é possível remover este modelo porque existem activos associados a ele.'
            ], 409);
        }

        return response()->json([
            'message' => 'Falha ao remover modelo.'
        ], 500);
    }
}


}
