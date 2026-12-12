<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Programa extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDENTE = 'Pendente';
    public const STATUS_EM_ANDAMENTO = 'Em Andamento';
    public const STATUS_CONCLUIDA = 'Concluida';
    public const STATUS_VENCIDA = 'Vencida';

    protected $table = 'programas';

    protected $fillable = [

        'ativo_id',
        'area_id',
        'user_id',
        'tipo_manutencao',
        'prioridade',
        'data_programada',
        'data_proxima',
        'data_conclusao',
        'custo',
        'frequencia',
        'descricao',
        'status',

    ];

    /** Estatísticas oficiais compartilhadas por todas as páginas. */
    public static function statistics(): array {

        $totals = static::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as pendentes", [self::STATUS_PENDENTE])
            ->selectRaw("SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as em_andamento", [self::STATUS_EM_ANDAMENTO])
            ->selectRaw("SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as concluidas", [self::STATUS_CONCLUIDA])
            ->selectRaw("SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as vencidas", [self::STATUS_VENCIDA])
            ->first();

        return [
            'total_programadas' => (int) ($totals->total ?? 0),
            'pendentes' => (int) ($totals->pendentes ?? 0),
            'em_andamento' => (int) ($totals->em_andamento ?? 0),
            'concluidas' => (int) ($totals->concluidas ?? 0),
            'vencidas' => (int) ($totals->vencidas ?? 0),
        ];
    }

    /**
     * Manutenções efetivamente concluídas até uma data de referência.
     * Impede que conclusões futuras sejam tratadas como histórico ou custo realizado.
     */

    public function scopeCompletedThrough(Builder $query, Carbon|string|null $date = null): Builder
    {
        $through = $date ? Carbon::parse($date)->toDateString() : now()->toDateString();

        return $query
            ->where('status', self::STATUS_CONCLUIDA)
            ->whereNotNull('data_conclusao')
            ->whereDate('data_conclusao', '<=', $through);
    }

    public function ativo()
    {
        return $this->belongsTo(Ativo::class, 'ativo_id')->withTrashed();
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id')->withTrashed();
    }

    public function tecnico()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
