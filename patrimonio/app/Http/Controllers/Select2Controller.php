<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\AreaAsPolo;
use App\Models\Ativo;
use App\Models\Categoria;
use App\Models\Fornecedore;
use App\Models\Marca;
use App\Models\Modelo;
use App\Models\Subcategoria;
use App\Models\User;
use App\Support\AtivoProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class Select2Controller extends Controller
{
    private const RESULT_LIMIT = 10;

    public function options(Request $request, string $resource): JsonResponse
    {
        $term = mb_substr(trim((string) $request->input('q', $request->input('term', ''))), 0, 100);
        $like = '%'.addcslashes($term, '\\%_').'%';

        $query = $this->queryFor($resource, $request, $term, $like);
        $items = $query
            ->limit(self::RESULT_LIMIT)
            ->get();

        $results = $this->formatResults($resource, $items);

        return response()->json([
            'results' => $results->values(),
            'pagination' => ['more' => false],
        ]);
    }

    private function queryFor(string $resource, Request $request, string $term, string $like): Builder
    {
        return match ($resource) {
            'categorias' => Categoria::query()
                ->where('status', 'Active')
                ->when($term !== '', fn (Builder $query) => $query->where('name', 'like', $like))
                ->orderBy('name'),

            'subcategorias' => Subcategoria::query()
                ->where('status', 'Active')
                ->when(
                    $request->filled('categoria_id'),
                    fn (Builder $query) => $query->where('categoria_id', $request->integer('categoria_id')),
                    fn (Builder $query) => $query->whereRaw('1 = 0')
                )
                ->when($term !== '', fn (Builder $query) => $query->where('name', 'like', $like))
                ->orderBy('name'),

            'marcas' => Marca::query()
                ->where('status', 'Active')
                ->when(
                    $request->filled('categoria_id'),
                    fn (Builder $query) => $query->where('categoria_id', $request->integer('categoria_id'))
                )
                ->when($term !== '', fn (Builder $query) => $query->where('name', 'like', $like))
                ->orderBy('name'),

            'modelos' => Modelo::query()
                ->where('status', 'Active')
                ->when(
                    $request->filled('marca_id'),
                    fn (Builder $query) => $query->where('marca_id', $request->integer('marca_id')),
                    fn (Builder $query) => $query->whereRaw('1 = 0')
                )
                ->when($term !== '', fn (Builder $query) => $query->where('name', 'like', $like))
                ->orderBy('name'),

            'areas' => Area::query()
                ->where('status', 'Active')
                ->when($term !== '', fn (Builder $query) => $query->where('name', 'like', $like))
                ->orderBy('name'),

            'areas-polo' => AreaAsPolo::query()
                ->with(['area:id,name', 'polo:id,name'])
                ->where('status', 'Active')
                ->whereHas('area', fn (Builder $query) => $query->whereNull('areas.deleted_at'))
                ->whereHas('polo', fn (Builder $query) => $query->whereNull('polos.deleted_at'))
                ->when($term !== '', function (Builder $query) use ($like) {
                    $query->where(function (Builder $query) use ($like) {
                        $query->whereHas('area', fn (Builder $area) => $area->where('name', 'like', $like))
                            ->orWhereHas('polo', fn (Builder $polo) => $polo->where('name', 'like', $like));
                    });
                })
                ->orderBy('area_id')
                ->orderBy('polo_id'),

            'fornecedores' => Fornecedore::query()
                ->where('status', 'Active')
                ->when($term !== '', fn (Builder $query) => $query->where('nome', 'like', $like))
                ->orderBy('nome'),

            'responsaveis' => User::query()
                ->when($term !== '', fn (Builder $query) => $query->where('name', 'like', $like))
                ->orderBy('name'),

            'ativos' => Ativo::query()
                ->with(['area.area:id,name', 'area.polo:id,name', 'responsavel:id,name'])
                ->when($term !== '', function (Builder $query) use ($like) {
                    $query->where(function (Builder $query) use ($like) {
                        $query->where('etiqueta', 'like', $like)
                            ->orWhere('descricao', 'like', $like);
                    });
                })
                ->orderBy('etiqueta'),

            default => abort(404),
        };
    }

    private function formatResults(string $resource, Collection $items): Collection
    {
        return $items->map(function ($item) use ($resource) {
            return match ($resource) {
                'categorias' => [
                    'id' => $item->id,
                    'text' => $item->name,
                    'name' => $item->name,
                    'profile_key' => AtivoProfile::profileKeyForCategoria($item),
                ],
                'subcategorias', 'marcas', 'modelos', 'areas' => [
                    'id' => $item->id,
                    'text' => $item->name,
                    'name' => $item->name,
                    ...($resource === 'marcas' ? ['categoria_id' => $item->categoria_id] : []),
                ],
                'areas-polo' => [
                    'id' => $item->id,
                    'text' => trim(($item->area?->name ?? '').($item->polo ? ' - '.$item->polo->name : '')),
                    'name' => $item->area?->name,
                    'area_id' => $item->area_id,
                    'polo_id' => $item->polo_id,
                ],
                'fornecedores' => [
                    'id' => $item->id,
                    'text' => $item->nome,
                    'name' => $item->nome,
                ],
                'responsaveis' => [
                    'id' => $item->id,
                    'text' => $item->name,
                    'name' => $item->name,
                ],
                'ativos' => [
                    'id' => $item->id,
                    'text' => trim($item->etiqueta.' - '.$item->descricao),
                    'etiqueta' => $item->etiqueta,
                    'descricao' => $item->descricao,
                    'area_id' => $item->area_id,
                    'user_id' => $item->user_id,
                    'area_text' => $item->area
                        ? trim(($item->area->name ?? '').($item->area->polo ? ' - '.$item->area->polo->name : ''))
                        : null,
                    'user_text' => $item->responsavel?->name,
                    'foto_url' => $item->arquivo_fotografico
                        ? Storage::url($item->arquivo_fotografico)
                        : null,
                ],
            };
        });
    }
}
