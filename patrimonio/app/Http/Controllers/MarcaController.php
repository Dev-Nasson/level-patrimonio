<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Categoria;
use Illuminate\Validation\Rule;

class MarcaController extends Controller
{


    
    public function __construct()
    {
        $this->middleware('permission:marca.view')->only(['index', 'show']);
        $this->middleware('permission:marca.create')->only(['store', 'create']);
        $this->middleware('permission:marca.edit')->only(['update', 'edit']);
        $this->middleware('permission:marca.delete')->only(['destroy']);
    }
public function index(Request $request)
    {

        // $marcas = Marca::orderBy('created_at', 'desc')->get();
        $marcas = Marca::orderBy('created_at','desc')->with('categoria')->get();

        // $categorias = Categoria::where('status', 'Active')->get();

        // ✅ Se for AJAX / fetch
        if ($request->expectsJson()) {
            return response()->json([
                'marcas' => $marcas,
                // 'categorias' => $categorias
            ]);
        }

        return view('pages.marcasmodelos.index', compact('marcas'));
    }


    // public function index(Request $request)
    // {
    //     $marcas = Marca::orderBy('created_at', 'desc')->get();

    //     if ($request->expectsJson()) {
    //         return response()->json($marcas);
    //     }

    //     return view('pages.marcasmodelos.index', compact('marcas'));
    // }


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
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->whereNull('deleted_at')],
        ]);

        $marca = Marca::create($validated);

        return response()->json([
            'message' => 'Marca criada com sucesso!',
            'data'    => $marca
        ], 201);
    }


    /**
     * Display the specified resource.
     */
    public function show(Marca $categoria)
    {
        return view('pages.categoria.show', compact('categoria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Marca $categoria)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Marca $marca): JsonResponse
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'status' => 'required|string',
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->whereNull('deleted_at')],
        ]);

        $marca->update($validated);

        return response()->json([
            'message' => 'Marca atualizada com sucesso!',
            'data'    => $marca
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Marca $marca): JsonResponse
    {
        $marca->delete();

        return response()->json([
            'message' => 'Marca eliminada com sucesso'
        ]);
    }
}
