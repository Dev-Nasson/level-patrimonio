<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Rentabilizacao extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_RENTAVEL = 'Rentável';
    public const STATUS_NAO_RENTAVEL = 'Não rentável';
    public const STATUS_AUXILIAR = 'Auxiliar';

    public const TIPO_LOCACAO = 'Locação';
    public const TIPO_PRODUCAO = 'Produção';
    public const TIPO_SERVICOS = 'Serviços';

    protected $table = 'rentabilizacaos';

    protected $fillable = [
        'ativo_id',
        'tipo_rentabilizacao',
        'receita_estimada',
        'custos_associados',
        'roi_calculado',
        'periodo',
        'observacoes',
        'status',
    ];

    protected $appends = [
        'resultado_liquido',
    ];

    public static function tipoOptions(): array
    {
        return [
            self::TIPO_LOCACAO,
            self::TIPO_PRODUCAO,
            self::TIPO_SERVICOS,
        ];
    }

    public static function periodoOptions(): array
    {
        return ['Mensal', 'Trimestral', 'Semestral', 'Anual'];
    }

    public static function normalizeTipo(?string $tipo): string
    {
        $value = trim((string) $tipo);
        $key = self::normalizedKey($value);

        return match ($key) {
            'aluguer', 'aluguel', 'locacao' => self::TIPO_LOCACAO,
            'partilha', 'partilha interna', 'producao' => self::TIPO_PRODUCAO,
            'revenda', 'servico', 'servicos', 'uso interno' => self::TIPO_SERVICOS,
            default => $value,
        };
    }

    public static function acceptedTipoInputs(): array
    {
        return array_values(array_unique([
            ...self::tipoOptions(),
            'Aluguer',
            'Aluguel',
            'Partilha',
            'Partilha interna',
            'Revenda',
            'Serviço',
            'Servico',
            'Servicos',
            'Uso interno',
        ]));
    }

    public static function tipoRawValues(?string $tipo): array
    {
        return match (self::normalizeTipo($tipo)) {
            self::TIPO_LOCACAO => [self::TIPO_LOCACAO, 'Aluguer', 'Aluguel'],
            self::TIPO_PRODUCAO => [self::TIPO_PRODUCAO, 'Partilha', 'Partilha interna'],
            self::TIPO_SERVICOS => [self::TIPO_SERVICOS, 'Serviço', 'Servico', 'Servicos', 'Revenda', 'Uso interno'],
            default => [(string) $tipo],
        };
    }

    public static function normalizeStatus(?string $status): string
    {
        $value = trim((string) $status);

        if ($value === '') {
            return self::STATUS_NAO_RENTAVEL;
        }

        $key = self::normalizedKey($value);

        if (in_array($key, ['rentavel', 'active', 'activo', 'concluido'], true)) {
            return self::STATUS_RENTAVEL;
        }

        if (in_array($key, ['nao rentavel', 'block', 'em analise', 'inativo', 'inactivo'], true)) {
            return self::STATUS_NAO_RENTAVEL;
        }

        if ($key === 'auxiliar') {
            return self::STATUS_AUXILIAR;
        }

        return $value;
    }

    public static function isRentavelStatus(?string $status): bool
    {
        return self::normalizeStatus($status) === self::STATUS_RENTAVEL;
    }

    public static function acceptedStatusInputs(): array
    {
        return [
            self::STATUS_RENTAVEL,
            self::STATUS_NAO_RENTAVEL,
            self::STATUS_AUXILIAR,
            'Rentavel',
            'Nao rentavel',
            'Não rentavel',
            'Active',
            'Activo',
            'Concluído',
            'Concluido',
            'Block',
            'Em análise',
            'Em analise',
            'Inativo',
            'Inactivo',
        ];
    }

    public static function rentavelRawStatuses(): array
    {
        return [
            self::STATUS_RENTAVEL,
            'Rentavel',
            'Active',
            'Activo',
            'Concluído',
            'Concluido',
        ];
    }

    public static function naoRentavelRawStatuses(): array
    {
        return [
            self::STATUS_NAO_RENTAVEL,
            'Nao rentavel',
            'Não rentavel',
            'Block',
            'Em análise',
            'Em analise',
            'Inativo',
            'Inactivo',
        ];
    }

    public static function auxiliarRawStatuses(): array
    {
        return [self::STATUS_AUXILIAR];
    }

    public function ativo()
    {
        return $this->belongsTo(Ativo::class, 'ativo_id')->withTrashed();
    }

    public function getTipoRentabilizacaoAttribute($value): string
    {
        return self::normalizeTipo((string) $value);
    }

    public function setTipoRentabilizacaoAttribute($value): void
    {
        $this->attributes['tipo_rentabilizacao'] = self::normalizeTipo((string) $value);
    }

    public function getStatusAttribute($value): string
    {
        return self::normalizeStatus((string) $value);
    }

    public function setStatusAttribute($value): void
    {
        $this->attributes['status'] = self::normalizeStatus((string) $value);
    }

    public function getResultadoLiquidoAttribute(): string
    {
        return number_format($this->calculateResultadoLiquido(), 2, '.', '');
    }

    public function getRoiCalculadoAttribute($value): string
    {
        return number_format($this->calculateRoiPercentual(), 2, '.', '');
    }

    public function calculateResultadoLiquido(): float
    {
        $receita = $this->toNumeric($this->attributes['receita_estimada'] ?? 0);
        $custos = $this->toNumeric($this->attributes['custos_associados'] ?? 0);

        return $receita - $custos;
    }

    public function calculateRoiPercentual(): float
    {
        $custos = $this->toNumeric($this->attributes['custos_associados'] ?? 0);

        if ($custos <= 0) {
            return 0.0;
        }

        return ($this->calculateResultadoLiquido() / $custos) * 100;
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

    private static function normalizedKey(string $value): string
    {
        return Str::of($value)
            ->lower()
            ->ascii()
            ->replace(['_', '-'], ' ')
            ->squish()
            ->toString();
    }
}
