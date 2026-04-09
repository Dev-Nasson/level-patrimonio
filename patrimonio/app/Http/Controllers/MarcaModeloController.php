<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Marca;
use App\Models\Categoria;

class MarcaModeloController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('permission:marcarmodelo.view')->only(['index', 'show']);
        $this->middleware('permission:marcarmodelo.create')->only(['store', 'create']);
        $this->middleware('permission:marcarmodelo.edit')->only(['update', 'edit']);
        $this->middleware('permission:marcarmodelo.delete')->only(['destroy']);
    }
/**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Marca::where('status', 'Active')->get();
        $categorias = Categoria::where('status', 'Active')->get();

        return view('pages.marcasmodelos.index',compact('items','categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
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
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
