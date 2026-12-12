<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;

class Ativo extends Model
{
    use HasFactory, SoftDeletes;

    public const REGIME_NORMAL = 'normal';
    public const REGIME_2_TURNOS = '2_turnos';
    public const REGIME_LABORACAO_CONTINUA = 'laboracao_continua';

    protected $table = 'ativos';

    protected $fillable = [
        'etiqueta',
        'descricao',
        'categoria_id',
        'subcategoria_id',
        'marca_id',
        'modelo_id',
        'user_id',
        'area_id',
        'fornecedor_id',
        'nivel',
        'valor_aquisicao',
        'data_aquisicao',
        'vida_util_anos',
        'valor_residual',
        'metodo_depreciacao',
        'regime_amortizacao',
        'taxa_amortizacao',
        'depreciacao_acumulada',
        'valor_atual',
        'arquivo_fotografico',
        'status',
        'documentos_relacionados',
        'dados_especificos',
        'estado',
        'intervalo_manutencao',
        'intervalo_tipo',
        'proxima_manutencao',
        'manutencao_racionalizavel',
        'observacoes',
    ];

    protected $casts = [
        'documentos_relacionados' => 'array',
        'dados_especificos' => 'array',
        'manutencao_racionalizavel' => 'boolean',
        'data_aquisicao' => 'date',
        'valor_aquisicao' => 'decimal:2',
        'valor_residual' => 'decimal:2',
        'taxa_amortizacao' => 'decimal:2',
        'depreciacao_acumulada' => 'decimal:2',
        'valor_atual' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::saving(function (Ativo $ativo) {
            $ativo->recalcularAmortizacao();
        });
    }

    public function getRouteKey(): mixed
    {
        return static::encodeRouteKey((string) $this->getKey());
    }

    public function resolveRouteBinding($value, $field = null)
    {
        $resolvedValue = static::decodeRouteKey((string) $value);

        if ($resolvedValue === null) {
            return null;
        }

        return $this->where($field ?? $this->getRouteKeyName(), $resolvedValue)->first();
    }

    public function getRouteKeyAttribute(): string
    {
        return $this->getRouteKey();
    }

    public function recalcularAmortizacao(?Carbon $ref = null): void {

        $ref = $ref ?: now();

        $valor = (float) ($this->valor_aquisicao ?? 0);
        $residual = (float) ($this->valor_residual ?? 0);
        $vida = (int) ($this->vida_util_anos ?? 0);

        if (empty($this->metodo_depreciacao)) {
            $this->metodo_depreciacao = 'linear';
        }

        $this->regime_amortizacao = $this->regimeAmortizacao();

        if ($vida <= 0 || $valor <= 0) {

            $this->taxa_amortizacao = null;
            $this->depreciacao_acumulada = 0;
            $this->valor_atual = $valor;
            return;
        }

        $taxaAplicada = $this->taxaAmortizacaoAplicada();
        $this->taxa_amortizacao = round($taxaAplicada, 2);

        $base = max($valor - $residual, 0);

        if ($base <= 0) {
            $this->depreciacao_acumulada = 0;
            $this->valor_atual = $valor;
            return;
        }

        $mesesUso = 0;
        if (! empty($this->data_aquisicao)) {
            $dataAquisicao = Carbon::parse($this->data_aquisicao);
            $mesesUso = max($dataAquisicao->diffInMonths($ref, false), 0);
        }

        $quotaMensal = ($base * ($taxaAplicada / 100)) / 12;
        $deprec = min($quotaMensal * $mesesUso, $base);

        $this->depreciacao_acumulada = round($deprec, 2);

        $valorAtual = max($valor - $deprec, $residual);
        $this->valor_atual = round($valorAtual, 2);
    }

    public static function regimesAmortizacaoOptions(): array
    {
        return [
            self::REGIME_NORMAL => 'Normal',
            self::REGIME_2_TURNOS => 'Majorada (2 turnos)',
            self::REGIME_LABORACAO_CONTINUA => 'Majorada (laboracao continua)',
        ];
    }

    public static function regimeAmortizacaoLabel(?string $regime): string
    {
        return self::regimesAmortizacaoOptions()[$regime ?? self::REGIME_NORMAL]
            ?? self::regimesAmortizacaoOptions()[self::REGIME_NORMAL];
    }

    public function regimeAmortizacao(): string
    {
        $regime = (string) ($this->regime_amortizacao ?: self::REGIME_NORMAL);

        return array_key_exists($regime, self::regimesAmortizacaoOptions())
            ? $regime
            : self::REGIME_NORMAL;
    }

    public function fatorMajoracaoAmortizacao(?string $regime = null): float
    {
        $regime = $regime ?: $this->regimeAmortizacao();

        return match ($regime) {
            self::REGIME_2_TURNOS => 1.25,
            self::REGIME_LABORACAO_CONTINUA => 1.50,
            default => 1.0,
        };
    }

    public function taxaNormalAmortizacao(): float
    {
        $vida = (int) ($this->vida_util_anos ?? 0);

        if ($vida <= 0) {
            return 0.0;
        }

        return 100 / $vida;
    }

    public function taxaAmortizacaoAplicada(): float
    {
        return $this->taxaNormalAmortizacao() * $this->fatorMajoracaoAmortizacao();
    }

    public function prazoAmortizacaoMesesEstimado(): ?int
    {
        $vida = (int) ($this->vida_util_anos ?? 0);
        if ($vida <= 0) {
            return null;
        }

        return (int) round(($vida * 12) / $this->fatorMajoracaoAmortizacao());
    }

    public function getRegimeAmortizacaoLabelAttribute(): string
    {
        return self::regimeAmortizacaoLabel($this->regimeAmortizacao());
    }

    public function getDadosEspecificosAttribute($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        return $value ? (json_decode($value, true) ?: []) : [];
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class)->withTrashed();
    }

    public function subcategoria()
    {
        return $this->belongsTo(Subcategoria::class)->withTrashed();
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class)->withTrashed();
    }

    public function modelo()
    {
        return $this->belongsTo(Modelo::class)->withTrashed();
    }

    public function responsavel()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function area()
    {
        return $this->belongsTo(AreaAsPolo::class, 'area_id')->withTrashed();
    }

    public function fornecedor()
    {
        return $this->belongsTo(Fornecedore::class, 'fornecedor_id')->withTrashed();
    }

    public function programas()
    {
        return $this->hasMany(Programa::class, 'ativo_id');
    }

    private static function encodeRouteKey(string $value): string
    {
        $encrypted = Crypt::encryptString($value);

        return rtrim(strtr($encrypted, '+/', '-_'), '=');
    }

    private static function decodeRouteKey(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        if (ctype_digit($value)) {
            return $value;
        }

        $normalized = strtr($value, '-_', '+/');
        $padding = strlen($normalized) % 4;
        if ($padding > 0) {
            $normalized .= str_repeat('=', 4 - $padding);
        }

        try {
            $decoded = Crypt::decryptString($normalized);
        } catch (DecryptException) {
            return null;
        }

        return ctype_digit($decoded) ? $decoded : null;
    }
}
