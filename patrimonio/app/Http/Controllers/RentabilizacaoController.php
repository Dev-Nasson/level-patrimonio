<?php

namespace App\Http\Controllers;

use App\Models\Rentabilizacao;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class RentabilizacaoController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:rentabilizacao.view')->only(['index', 'show']);
        $this->middleware('permission:rentabilizacao.create')->only(['store', 'create']);
        $this->middleware('permission:rentabilizacao.edit')->only(['update', 'edit']);
        $this->middleware('permission:rentabilizacao.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $rentabilizacoes = Rentabilizacao::with('ativo')
            ->orderByDesc('id')
            ->get();

        $base = $rentabilizacoes->filter(fn ($r) => Rentabilizacao::isRentavelStatus($r->status));

        $stats = [
            'receita_mensal_total' => $base->sum(fn ($r) => $this->toNumeric($r->receita_estimada)),
            'custos_total' => $base->sum(fn ($r) => $this->toNumeric($r->custos_associados)),
            'resultado_liquido_total' => $base->sum(fn ($r) => $this->toNumeric($r->resultado_liquido)),
            'roi_medio' => round((float) $base->avg(fn ($r) => $this->toNumeric($r->roi_calculado)), 2),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'rentabilizacoes' => $rentabilizacoes,
                'stats' => $stats,
            ]);
        }

        return view('pages.rentabilizacao.index');
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $this->validatedPayload($request);

        $rent = Rentabilizacao::create($payload);
        $rent->load('ativo');

        return response()->json([
            'message' => 'Rentabilização criada com sucesso!',
            'data' => $rent,
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $rent = Rentabilizacao::with('ativo')->findOrFail($id);

        return response()->json(['data' => $rent]);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $rent = Rentabilizacao::findOrFail($id);
        $payload = $this->validatedPayload($request);

        $rent->update($payload);
        $rent->refresh()->load('ativo');

        return response()->json([
            'message' => 'Rentabilização atualizada com sucesso!',
            'data' => $rent,
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $rent = Rentabilizacao::findOrFail($id);
        $rent->delete();

        return response()->json([
            'message' => 'Rentabilização eliminada com sucesso',
        ]);
    }

    private function validatedPayload(Request $request): array
    {
        $validated = $request->validate([
            'ativo_id' => ['required', 'integer', Rule::exists('ativos', 'id')->whereNull('deleted_at')],
            'tipo_rentabilizacao' => ['required', 'string', Rule::in(Rentabilizacao::acceptedTipoInputs())],
            'receita_estimada' => 'required|numeric|min:0',
            'custos_associados' => 'required|numeric|min:0',
            'periodo' => ['required', 'string', Rule::in(Rentabilizacao::periodoOptions())],
            'observacoes' => 'nullable|string',
            'status' => ['required', 'string', Rule::in(Rentabilizacao::acceptedStatusInputs())],
        ], [
            'receita_estimada.numeric' => 'A receita estimada deve ser numérica.',
            'custos_associados.numeric' => 'Os custos associados devem ser numéricos.',
            'receita_estimada.min' => 'A receita estimada não pode ser negativa.',
            'custos_associados.min' => 'Os custos associados não podem ser negativos.',
        ]);

        $receita = (float) $validated['receita_estimada'];
        $custos = (float) $validated['custos_associados'];
        $resultadoLiquido = $receita - $custos;
        $roiCalculado = $custos > 0 ? (($resultadoLiquido / $custos) * 100) : 0;

        $validated['receita_estimada'] = number_format($receita, 2, '.', '');
        $validated['custos_associados'] = number_format($custos, 2, '.', '');
        $validated['roi_calculado'] = number_format($roiCalculado, 2, '.', '');
        $validated['tipo_rentabilizacao'] = Rentabilizacao::normalizeTipo($validated['tipo_rentabilizacao']);
        $validated['status'] = Rentabilizacao::normalizeStatus($validated['status']);

        return $validated;
    }

    private function toNumeric($value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $normalized = strtolower((string) $value);
        $normalized = str_replace(['kwzs', 'kwz', 'kz', ' '], '', $normalized);
        $normalized = preg_replace('/[^0-9\.,-]/', '', $normalized);

        if (str_contains($normalized, '.') && str_contains($normalized, ',')) {
            $normalized = str_replace('.', '', $normalized);
            $normalized = str_replace(',', '.', $normalized);
        } elseif (str_contains($normalized, ',')) {
            $normalized = str_replace(',', '.', $normalized);
        }

        return (float) $normalized;
    }
}
