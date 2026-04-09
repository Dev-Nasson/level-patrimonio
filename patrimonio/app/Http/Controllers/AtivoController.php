<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Ativo;
use App\Models\Categoria;
use App\Models\Fornecedore;
use App\Models\Marca;
use App\Models\Modelo;
use App\Models\Programa;
use App\Models\Subcategoria;
use App\Models\User;
use App\Support\AtivoProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AtivoController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ativo.view')->only(['index', 'show']);
        $this->middleware('permission:ativo.create')->only(['store', 'create']);
        $this->middleware('permission:ativo.edit')->only(['update', 'edit']);
        $this->middleware('permission:ativo.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            $query = Ativo::with(['categoria', 'marca', 'modelo', 'responsavel', 'area.polo']);

            $query->when($request->categoria, fn ($q) => $q->where('categoria_id', $request->categoria));
            $query->when($request->area, fn ($q) => $q->where('area_id', $request->area));
            $query->when($request->marca, fn ($q) => $q->where('marca_id', $request->marca));
            $query->when($request->responsavel, fn ($q) => $q->where('user_id', $request->responsavel));
            $query->when($request->estado, fn ($q) => $q->where('estado', $request->estado));

            $query->when($request->search, function ($q) use ($request) {
                $q->where(function ($sub) use ($request) {
                    $sub->where('etiqueta', 'like', "%{$request->search}%")
                        ->orWhere('descricao', 'like', "%{$request->search}%");
                });
            });

            $ativos = $query->latest()->get();
            $ativos->each->append('route_key');
            $totalAtivos = $ativos->count();
            $valorTotal = (float) $ativos->sum('valor_aquisicao');
            $valorTotalAtual = (float) $ativos->sum(fn ($a) => $a->valor_atual ?? $a->valor_aquisicao ?? 0);
            $depreciacaoTotal = (float) $ativos->sum(fn ($a) => $a->depreciacao_acumulada ?? 0);
            $percentDepreciado = $valorTotal > 0 ? round(($depreciacaoTotal / $valorTotal) * 100, 2) : 0;

            $ativosAmortizados = $ativos->filter(function ($a) {
                $valorAtual = (float) ($a->valor_atual ?? $a->valor_aquisicao ?? 0);
                $residual = (float) ($a->valor_residual ?? 0);

                return $valorAtual <= $residual + 0.01;
            })->count();

            $operacionais = $ativos->where('estado', 'Operacional')->count();
            $inativos = $ativos->where('estado', 'Inativo')->count();

            return response()->json([
                'ativos' => $ativos,
                'stats' => [
                    'total' => $totalAtivos,
                    'valor_total' => $valorTotal,
                    'valor_total_atual' => $valorTotalAtual,
                    'depreciacao_total' => $depreciacaoTotal,
                    'percent_depreciado' => $percentDepreciado,
                    'ativos_amortizados' => $ativosAmortizados,
                    'operacionais' => $operacionais,
                    'inativos' => $inativos,
                ],
            ]);
        }

        return view('pages.inventario.index', [
            'categorias' => Categoria::where('status', 'Active')->orderBy('name')->get(),
            'marcas' => Marca::where('status', 'Active')->orderBy('name')->get(),
            'areas' => Area::with('polo')->where('status', 'Active')->orderBy('name')->get(),
            'responsaveis' => User::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('pages.inventario.create', [
            'categorias' => Categoria::where('status', 'Active')->orderBy('name')->get(),
            'marcas' => Marca::where('status', 'Active')->orderBy('name')->get(),
            'responsaveis' => User::orderBy('name')->get(),
            'areas' => Area::with('polo')->where('status', 'Active')->orderBy('name')->get(),
            'fornecedores' => Fornecedore::where('status', 'Active')->orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->rules($request));

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $payload = $this->preparePayload($request, $validated);
        $ativo = Ativo::create($payload);

        return response()->json([
            'success' => true,
            'message' => 'Ativo cadastrado com sucesso!',
            'data' => $ativo,
        ], 201);
    }

    public function show(Ativo $ativo)
    {
        $ativo->load([
            'categoria:id,name',
            'subcategoria:id,name',
            'marca:id,name',
            'modelo:id,name',
            'area:id,polo_id,name',
            'area.polo:id,name',
            'responsavel:id,name',
            'fornecedor:id,nome',
        ]);

        $ativo->recalcularAmortizacao();
        if ($ativo->isDirty(['taxa_amortizacao', 'depreciacao_acumulada', 'valor_atual'])) {
            $ativo->saveQuietly();
        }

        $historicosManutencao = Programa::with('tecnico:id,name')
            ->where('ativo_id', $ativo->id)
            ->where('status', 'Concluida')
            ->orderByDesc('data_conclusao')
            ->orderByDesc('created_at')
            ->take(2)
            ->get();

        return view('pages.inventario.show', compact('ativo', 'historicosManutencao'));
    }

    public function edit(Ativo $ativo)
    {
        $subcategorias = Subcategoria::where('categoria_id', $ativo->categoria_id)->where('status', 'Active')->orderBy('name')->get();
        $modelos = Modelo::where('marca_id', $ativo->marca_id)->where('status', 'Active')->orderBy('name')->get();

        return view('pages.inventario.edit', [
            'ativo' => $ativo,
            'categorias' => Categoria::where('status', 'Active')->orderBy('name')->get(),
            'marcas' => Marca::where('status', 'Active')->orderBy('name')->get(),
            'areas' => Area::with('polo')->where('status', 'Active')->orderBy('name')->get(),
            'responsaveis' => User::orderBy('name')->get(),
            'fornecedores' => Fornecedore::where('status', 'Active')->orderBy('nome')->get(),
            'subcategorias' => $subcategorias,
            'modelos' => $modelos,
        ]);
    }

    public function update(Request $request, Ativo $ativo)
    {
        $validator = Validator::make($request->all(), $this->rules($request, $ativo));

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();
        $payload = $this->preparePayload($request, $validated, $ativo);
        $ativo->update($payload);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Ativo atualizado com sucesso!',
                'redirect' => route('ativos.index'),
                'data' => $ativo->fresh(),
            ], 200);
        }

        return redirect()->route('ativos.index')->with('success', 'Ativo atualizado com sucesso!');
    }

    public function destroy(Ativo $ativo)
    {
        $ativo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ativo removido com sucesso!',
        ]);
    }

    private function rules(Request $request, ?Ativo $ativo = null): array
    {
        $categoriaId = $request->input('categoria_id');
        $marcaId = $request->input('marca_id');
        $categoria = $categoriaId ? Categoria::find($categoriaId) : null;

        $rules = [
            'etiqueta' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ativos', 'etiqueta')->ignore($ativo?->id),
            ],
            'descricao' => ['required', 'string', 'max:255'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'subcategoria_id' => [
                'nullable',
                Rule::exists('subcategorias', 'id')->where(fn ($query) => $query->where('categoria_id', $categoriaId)),
            ],
            'marca_id' => [
                'required',
                Rule::exists('marcas', 'id')->where(fn ($query) => $query->where('categoria_id', $categoriaId)),
            ],
            'modelo_id' => [
                'required',
                Rule::exists('modelos', 'id')->where(fn ($query) => $query->where('marca_id', $marcaId)),
            ],
            'user_id' => ['required', 'exists:users,id'],
            'area_id' => ['required', 'exists:areas,id'],
            'fornecedor_id' => ['nullable', 'exists:fornecedores,id'],
            'nivel' => ['required', 'string'],
            'valor_aquisicao' => ['required', 'numeric', 'min:0'],
            'data_aquisicao' => ['required', 'date'],
            'vida_util_anos' => ['required', 'integer', 'min:1'],
            'valor_residual' => ['nullable', 'numeric', 'min:0'],
            'metodo_depreciacao' => ['nullable', 'in:linear'],
            'dados_especificos' => ['nullable', 'array'],
            'observacoes' => ['nullable', 'string'],
            'proxima_manutencao' => ['nullable', 'date'],
            'intervalo_tipo' => ['nullable', 'string'],
            'intervalo_manutencao' => ['nullable', 'integer', 'min:0'],
            'manutencao_racionalizavel' => ['nullable', 'boolean'],
            'estado' => ['required', 'string'],
            'arquivo_fotografico' => ['nullable', 'image', 'max:90550048'],
            'documentos_relacionados.*' => ['nullable', 'file', 'max:90550048'],
        ];

        return array_merge($rules, AtivoProfile::validationRulesForCategoria($categoria));
    }

    private function preparePayload(Request $request, array $validated, ?Ativo $ativo = null): array
    {
        $categoria = Categoria::find($validated['categoria_id']);

        $validated['valor_residual'] = $validated['valor_residual'] ?? 0;
        $validated['metodo_depreciacao'] = $validated['metodo_depreciacao'] ?? 'linear';
        $validated['dados_especificos'] = AtivoProfile::sanitize($categoria, $request->input('dados_especificos', []));
        $validated['dados_especificos'] = empty($validated['dados_especificos']) ? null : $validated['dados_especificos'];

        if ($request->hasFile('arquivo_fotografico')) {
            $validated['arquivo_fotografico'] = $request->file('arquivo_fotografico')->store('ativos/imagens', 'public');
        }

        if ($request->hasFile('documentos_relacionados')) {
            $docs = [];
            foreach ($request->file('documentos_relacionados') as $doc) {
                $docs[] = $doc->store('ativos/documentos', 'public');
            }
            $validated['documentos_relacionados'] = $docs;
        }

        return $validated;
    }
}
