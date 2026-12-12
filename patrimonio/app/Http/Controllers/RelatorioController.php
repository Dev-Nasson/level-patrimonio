<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Categoria;
use App\Models\Fornecedore;
use App\Models\Marca;
use App\Models\Subcategoria;
use App\Models\User;
use App\Support\RelatorioBuilder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class RelatorioController extends Controller {

    public function __construct(){

        $this->middleware('permission:relatorio.view')->only(['index', 'pdf']);
        
    }

    public function index(Request $request){

        $payload = RelatorioBuilder::build($request);
        $allRows = collect($payload['rows']);
        $perPage = 10;
        $currentPage = max(1, (int) $request->input('pagina', 1));
        $lastPage = max(1, (int) ceil($allRows->count() / $perPage));
        $currentPage = min($currentPage, $lastPage);

        $payload['rows'] = new LengthAwarePaginator(
            $allRows->forPage($currentPage, $perPage)->values(),
            $allRows->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'pageName' => 'pagina',
                'query' => $request->except('pagina'),
            ]
        );

        return view('pages.relatorios.index', array_merge($payload, [

            'tiposRelatorio' => RelatorioBuilder::tipos(),
            'filterOptions' => RelatorioBuilder::filterOptions(),
            'categorias' => Categoria::orderBy('name')->get(),
            'subcategorias' => Subcategoria::with('categoria')->orderBy('name')->get(),
            'marcas' => Marca::with('categoria')->orderBy('name')->get(),
            'areas' => Area::orderBy('name')->get(),
            'fornecedores' => Fornecedore::orderBy('nome')->get(),
            'responsaveis' => User::orderBy('name')->get(),

        ]));
    }

    public function pdf(Request $request) {

        if (! class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return redirect()->route('relatorios.index', $request->query())
                ->with('error', 'Para gerar PDF, execute primeiro composer
                update ou composer install após atualizar as dependências do projecto.');
        }

        $payload = RelatorioBuilder::build($request, true);
        $filename = 'relatorio-' . $payload['tipo'] . '-' . now()->format('Ymd-His') . '.pdf';
        $pdf = Pdf::loadView('pages.relatorios.pdf', $payload)
            ->setPaper('a4', 'landscape');

        return $request->boolean('download')
            ? $pdf->download($filename)
            : $pdf->stream($filename);
    }
}
