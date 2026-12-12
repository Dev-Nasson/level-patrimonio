<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\DetalheCompra;
use App\Models\Fornecedore;
use App\Models\Ativo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CompraController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:compra.view')->only(['index', 'show']);
        $this->middleware('permission:compra.create')->only(['store', 'create']);
        $this->middleware('permission:compra.edit')->only(['update', 'edit']);
        $this->middleware('permission:compra.delete')->only(['destroy']);
    }

    public function index(Request $request)
{
    $compras = Compra::with(['fornecedor:id,nome'])
        ->withCount('detalhes') // detalhes_count
        ->with(['detalhes:id,compra_id,ativo_id,descricao', 'detalhes.ativo:id,etiqueta,descricao'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($c) {
            // lista curta para mostrar na tabela
            $ativos = $c->detalhes->map(function ($d) {
                if ($d->ativo) {
                    return trim(($d->ativo->etiqueta ?? '') . ' - ' . ($d->ativo->descricao ?? ''));
                }
                // item manual
                return $d->descricao;
            })->unique()->values();

            $c->ativos_lista = $ativos->take(3)->implode(', ');
            $c->ativos_total = $ativos->count(); // total de ativos/descrições diferentes
            return $c;
        });

    if ($request->expectsJson()) {
        return response()->json(['compras' => $compras]);
    }

    return view('pages.compra.index');
}


    public function formData(): JsonResponse
{
    $fornecedores = Fornecedore::select('id', 'nome')
        ->orderBy('nome')
        ->limit(10)
        ->get();

    $ativos = Ativo::select('id', 'etiqueta', 'descricao', 'arquivo_fotografico')
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get()
        ->map(function ($a) {
            return [
                'id'        => $a->id,
                'etiqueta'  => $a->etiqueta,
                'descricao' => $a->descricao,
                'foto_url'  => $a->arquivo_fotografico ? Storage::url($a->arquivo_fotografico) : null,
            ];
        });

    return response()->json([
        'fornecedores' => $fornecedores,
        'ativos'       => $ativos,
    ]);
}

    public function show(Request $request, $id): JsonResponse
{
    $compra = Compra::with([
            'fornecedor:id,nome',
            'detalhes',
            'detalhes.ativo:id,etiqueta,descricao,arquivo_fotografico'
        ])
        ->findOrFail($id);

    // acrescenta foto_url em cada ativo (para o modal)
    $compra->detalhes->each(function ($d) {
        if ($d->ativo && $d->ativo->arquivo_fotografico) {
            $d->ativo->foto_url = Storage::url($d->ativo->arquivo_fotografico);
        } else if ($d->ativo) {
            $d->ativo->foto_url = null;
        }
    });

    return response()->json(['data' => $compra]);
}

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateCompra($request);

        $compra = DB::transaction(function () use ($validated) {
            $compra = Compra::create([
                'fornecedor_id' => $validated['fornecedor_id'],
                'data_compra'   => $validated['data_compra'],
                'status'        => $validated['status'],
                'obs'           => $validated['obs'] ?? null,
                'total_compra'  => 0, // recalculado abaixo
            ]);

            $totalCompra = $this->syncDetalhes($compra, $validated['itens']);

            $compra->update(['total_compra' => $totalCompra]);

            return $compra;
        });

        $compra->load(['fornecedor:id,nome']);

        return response()->json([
            'message' => 'Compra criada com sucesso!',
            'data'    => $compra
        ], 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $validated = $this->validateCompra($request);

        $compra = DB::transaction(function () use ($validated, $id) {
            $compra = Compra::findOrFail($id);

            $compra->update([
                'fornecedor_id' => $validated['fornecedor_id'],
                'data_compra'   => $validated['data_compra'],
                'status'        => $validated['status'],
                'obs'           => $validated['obs'] ?? null,
            ]);

            // ✅ simples e seguro: apaga e recria itens
            $compra->detalhes()->delete();

            $totalCompra = $this->syncDetalhes($compra, $validated['itens']);
            $compra->update(['total_compra' => $totalCompra]);

            return $compra;
        });

        $compra->load(['fornecedor:id,nome']);

        return response()->json([
            'message' => 'Compra atualizada com sucesso!',
            'data'    => $compra
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $compra = Compra::findOrFail($id);
        $compra->delete();

        return response()->json(['message' => 'Compra eliminada com sucesso!']);
    }

    private function validateCompra(Request $request): array
    {
        return $request->validate([
            'fornecedor_id'        => ['required', Rule::exists('fornecedores', 'id')->whereNull('deleted_at')],
            'data_compra'          => 'required|date',
            'status'               => 'required|in:Pendente,Em Processo,Entregue,Cancelada',
            'obs'                  => 'nullable|string|max:2000',
            'itens'                => 'required|array|min:1',
            'itens.*.ativo_id'     => ['nullable', Rule::exists('ativos', 'id')->whereNull('deleted_at')],
            'itens.*.descricao'    => 'required|string|max:255',
            'itens.*.quantidade'   => 'required|integer|min:1',
            'itens.*.preco_unitario' => 'required|numeric|min:0.01',
            'itens.*.obs'          => 'nullable|string|max:2000',
        ]);
    }

    private function syncDetalhes(Compra $compra, array $itens): float
    {
        $totalCompra = 0;

        foreach ($itens as $item) {
            $qty = (int) $item['quantidade'];
            $pu  = (float) $item['preco_unitario'];
            $tot = round($qty * $pu, 2);

            DetalheCompra::create([
                'compra_id'      => $compra->id,
                'ativo_id'       => $item['ativo_id'] ?? null,
                'descricao'      => $item['descricao'],
                'quantidade'     => $qty,
                'preco_unitario' => $pu,
                'total'          => $tot,
                'obs'            => $item['obs'] ?? null,
            ]);

            $totalCompra += $tot;
        }

        return round($totalCompra, 2);
    }
}
