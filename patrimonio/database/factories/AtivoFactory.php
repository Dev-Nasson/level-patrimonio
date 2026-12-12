<?php

namespace Database\Factories;

use App\Models\AreaAsPolo;
use App\Models\Ativo;
use App\Models\Categoria;
use App\Models\Fornecedore;
use App\Models\Marca;
use App\Models\Modelo;
use App\Models\Subcategoria;
use App\Models\User;
use App\Support\AtivoProfile;
use App\Support\PatrimonioCatalog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class AtivoFactory extends Factory
{
    protected $model = Ativo::class;

    public function definition(): array
    {
        $categoria = Categoria::query()->where('status', 'Active')->inRandomOrder()->first();

        if (!$categoria) {
            $categoriaName = $this->faker->randomElement(PatrimonioCatalog::categoryNames());
            $categoria = Categoria::factory()->fromCatalog($categoriaName)->create();
        }

        $subcategoria = Subcategoria::query()
            ->where('categoria_id', $categoria->id)
            ->inRandomOrder()
            ->first();

        if (!$subcategoria) {
            $nomeSubcategoria = $this->faker->randomElement(PatrimonioCatalog::subcategorias($categoria) ?: [$this->faker->words(2, true)]);
            $subcategoria = Subcategoria::factory()->create([
                'categoria_id' => $categoria->id,
                'name' => $nomeSubcategoria,
                'status' => 'Active',
            ]);
        }

        $marca = Marca::query()
            ->where('categoria_id', $categoria->id)
            ->inRandomOrder()
            ->first();

        if (!$marca) {
            $nomeMarca = $this->faker->randomElement(array_keys(PatrimonioCatalog::marcas($categoria)) ?: [$this->faker->company()]);
            $marca = Marca::factory()->create([
                'categoria_id' => $categoria->id,
                'name' => $nomeMarca,
                'status' => 'Active',
            ]);
        }

        $modelo = Modelo::query()
            ->where('marca_id', $marca->id)
            ->inRandomOrder()
            ->first();

        if (!$modelo) {
            $nomeModelo = $this->faker->randomElement(PatrimonioCatalog::modelos($categoria, $marca->name) ?: [strtoupper($this->faker->bothify('MOD-###??'))]);
            $modelo = Modelo::factory()->create([
                'marca_id' => $marca->id,
                'name' => $nomeModelo,
                'status' => 'Active',
            ]);
        }

        $valor = $this->faker->randomFloat(2, 50000, 8000000);
        $residual = $this->faker->randomFloat(2, 5000, max($valor * 0.2, 5000));
        $vida = $this->faker->numberBetween(3, 15);
        $aquisicao = $this->faker->dateTimeBetween('-5 years', 'now')->format('Y-m-d');
        $createdAt = Carbon::parse($aquisicao);
        $descricaoBase = $this->faker->randomElement(PatrimonioCatalog::descricoes($categoria));
        $regime = $this->faker->randomElement([
            Ativo::REGIME_NORMAL,
            Ativo::REGIME_NORMAL,
            Ativo::REGIME_2_TURNOS,
            Ativo::REGIME_LABORACAO_CONTINUA,
        ]);

        return [
            'etiqueta' => strtoupper($this->faker->unique()->bothify('ATV-####')),
            'descricao' => sprintf('%s - %s %s', $descricaoBase, $marca->name, $modelo->name),
            'categoria_id' => $categoria->id,
            'subcategoria_id' => $subcategoria->id,
            'marca_id' => $marca->id,
            'modelo_id' => $modelo->id,
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory(),
            'area_id' => AreaAsPolo::query()->where('status', 'Active')->inRandomOrder()->value('id')
                ?? AreaAsPolo::factory(),
            'fornecedor_id' => Fornecedore::query()->inRandomOrder()->value('id') ?? Fornecedore::factory(),
            'nivel' => $this->faker->randomElement(['Baixo', 'Médio', 'Alto']),
            'valor_aquisicao' => $valor,
            'data_aquisicao' => $aquisicao,
            'vida_util_anos' => $vida,
            'valor_residual' => $residual,
            'metodo_depreciacao' => 'linear',
            'regime_amortizacao' => $regime,
            'arquivo_fotografico' => null,
            'documentos_relacionados' => [],
            'dados_especificos' => AtivoProfile::fakeData($categoria, $this->faker),
            'estado' => $this->faker->randomElement(['Operacional', 'Em Manutenção', 'Inativo']),
            'status' => $this->faker->randomElement(['Activo', 'Pendente', 'Inactivo']),
            'intervalo_manutencao' => $this->faker->randomElement([30, 90, 180, 365]),
            'intervalo_tipo' => 'dias',
            'proxima_manutencao' => $this->faker->dateTimeBetween('-20 days', '+120 days')->format('Y-m-d'),
            'manutencao_racionalizavel' => $this->faker->boolean(),
            'observacoes' => Arr::random([
                'Activo gerado automaticamente para testes.',
                'Equipamento com dados coerentes com a categoria selecionada.',
                'Registo patrimonial de demonstração.',
            ]),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }
}
