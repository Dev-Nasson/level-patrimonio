<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;

class Ativo extends Model
{
    use HasFactory;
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
        'observacoes'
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

    public function recalcularAmortizacao(?Carbon $ref = null): void
    {
        $ref = $ref ?: now();

        $valor = (float) ($this->valor_aquisicao ?? 0);
        $residual = (float) ($this->valor_residual ?? 0);
        $vida = (int) ($this->vida_util_anos ?? 0);

        if (empty($this->metodo_depreciacao)) {
            $this->metodo_depreciacao = 'linear';
        }

        // Sem vida útil / sem valor: não calcula
        if ($vida <= 0 || $valor <= 0) {
            $this->taxa_amortizacao = null;
            $this->depreciacao_acumulada = 0;
            $this->valor_atual = $valor;
            return;
        }

        // Taxa %
        $this->taxa_amortizacao = round(100 / $vida, 2);

        // Base depreciável
        $base = max($valor - $residual, 0);

        // Se residual >= valor, não deprecia
        if ($base <= 0) {
            $this->depreciacao_acumulada = 0;
            $this->valor_atual = $valor;
            return;
        }

        // Meses de uso (não pode ser negativo)
        $mesesUso = 0;
        if (!empty($this->data_aquisicao)) {
            $dataAquisicao = Carbon::parse($this->data_aquisicao);

            // ✅ diffInMonths(..., false) permite negativo → depois travamos em 0
            $mesesUso = $dataAquisicao->diffInMonths($ref, false);
            $mesesUso = max($mesesUso, 0);
        }

        $totalMesesVida = $vida * 12;
        $mesesUso = min($mesesUso, $totalMesesVida);

        $quotaMensal = $base / $totalMesesVida;
        $deprec = min($quotaMensal * $mesesUso, $base);

        $this->depreciacao_acumulada = round($deprec, 2);

        $valorAtual = $valor - $deprec;
        $valorAtual = max($valorAtual, $residual);

        $this->valor_atual = round($valorAtual, 2);
    }

    public function getDadosEspecificosAttribute($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        return $value ? (json_decode($value, true) ?: []) : [];
    }

    // relações
    public function categoria() { return $this->belongsTo(Categoria::class); }
    public function subcategoria() { return $this->belongsTo(Subcategoria::class); }
    public function marca() { return $this->belongsTo(Marca::class); }
    public function modelo() { return $this->belongsTo(Modelo::class); }
    public function responsavel() { return $this->belongsTo(User::class, 'user_id'); }
    public function area() { return $this->belongsTo(Area::class); }
    public function fornecedor() { return $this->belongsTo(Fornecedore::class, 'fornecedor_id'); }
    public function programas() { return $this->hasMany(Programa::class, 'ativo_id'); }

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

        // Mantém compatibilidade com URLs antigas /ativos/{id}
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
