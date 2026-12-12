<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\AreaAsPolo;
use App\Models\Ativo;
use App\Models\Categoria;
use App\Models\Compra;
use App\Models\DetalheCompra;
use App\Models\Fornecedore;
use App\Models\Historico;
use App\Models\Marca;
use App\Models\Modelo;
use App\Models\Movimentacoe;
use App\Models\Polo;
use App\Models\Programa;
use App\Models\Racionalizacao;
use App\Models\Rentabilizacao;
use App\Models\Subcategoria;
use App\Models\User;
use App\Support\AtivoProfile;
use App\Support\PatrimonioCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class PatrimonioDemoSeeder extends Seeder {

    public function run(): void {

        $faker = fake('pt_PT');
        $faker->seed(20260715);

        $fornecedores = collect([

            ['nome' => 'Tech Angola', 'contacto' => '923000001', 'email' => 'compras@techangola.test', 'endereco' => 'Luanda', 'ponto_focal' => 'Marta Silva'],
            ['nome' => 'AutoFrota Comercial', 'contacto' => '923000002', 'email' => 'vendas@autofrota.test', 'endereco' => 'Viana', 'ponto_focal' => 'Paulo Costa'],
            ['nome' => 'Industrial Prime', 'contacto' => '923000003', 'email' => 'suporte@industrialprime.test', 'endereco' => 'Cacuaco', 'ponto_focal' => 'Ana Pedro'],
            ['nome' => 'Office Solution', 'contacto' => '923000004', 'email' => 'geral@officesolution.test', 'endereco' => 'Talatona', 'ponto_focal' => 'Rui Fernandes'],
            ['nome' => 'MedCare Supply', 'contacto' => '923000005', 'email' => 'comercial@medcare.test', 'endereco' => 'Kilamba', 'ponto_focal' => 'Sofia Ramos'],

        ])->map(fn ($item) => Fornecedore::updateOrCreate(['email' => $item['email']], $item + ['status' => 'Active']))->values();


        collect([

            'Camama' => ['Administração', 'Financeiro', 'Recursos Humanos'],
            'Talatona' => ['TI', 'Logística', 'Operações'],
            'Viana' => ['Armazem Central', 'Oficina Técnica'],
            'Kilamba' => ['São de Ocupacional', 'Formassão'],

        ])->each(function ($areas, $poloNome) {

            $polo = Polo::updateOrCreate(['name' => $poloNome], ['status' => 'Active']);

            foreach ($areas as $areaNome) {
                $area = Area::updateOrCreate(['name' => $areaNome], ['status' => 'Active']);
                AreaAsPolo::updateOrCreate(
                    ['area_id' => $area->id, 'polo_id' => $polo->id],
                    ['status' => 'Active']
                );
            }

        });

        foreach (PatrimonioCatalog::categories() as $categoriaNome => $definition) {

            $categoria = Categoria::updateOrCreate(['name' => $categoriaNome], ['status' => 'Active']);

            foreach ($definition['subcategorias'] as $subcategoriaNome) {
                Subcategoria::updateOrCreate(
                    ['categoria_id' => $categoria->id, 'name' => $subcategoriaNome],
                    ['status' => 'Active']
                );
            }

            foreach ($definition['marcas'] as $marcaNome => $modelos) {
                $marca = Marca::updateOrCreate(
                    ['categoria_id' => $categoria->id, 'name' => $marcaNome],
                    ['status' => 'Active']
                );

                foreach ($modelos as $modeloNome) {
                    Modelo::updateOrCreate(
                        ['marca_id' => $marca->id, 'name' => $modeloNome],
                        ['status' => 'Active']
                    );
                }
            }
        }

        $tecnicos = collect([

            ['name' => 'Administrador do Sistema', 'email' => 'admin@patrimonio.local'],
            ['name' => 'Carlos Técnico', 'email' => 'carlos.tecnico@patrimonio.local'],
            ['name' => 'Joana Operações', 'email' => 'joana.operacoes@patrimonio.local'],
            ['name' => 'Paulo Inventário', 'email' => 'paulo.inventario@patrimonio.local'],

        ])->map(function ($user) {
            return User::firstOrCreate(
                ['email' => $user['email']],
                ['name' => $user['name'], 'password' => Hash::make('password'), 'status' => 'activo']
            );
        });

        $areas = AreaAsPolo::with('area')->where('status', 'Active')->get();
        $categorias = Categoria::with(['subcategorias', 'marca.modelo'])->where('status', 'Active')->orderBy('name')->get();
        $ativos = collect();
        $ativoSequence = 1;

        foreach ($categorias as $categoria) {
            $definition = PatrimonioCatalog::forCategory($categoria) ?? [];
            $descricoes = $definition['descricoes'] ?? ['Activo institucional'];
            $quantidadePorCategoria = in_array($categoria->name, ['Informática', 'Viaturas', 'Máquinas e Equipamentos Industriais'], true) ? 2 : 1;

            for ($i = 0; $i < $quantidadePorCategoria; $i++) {

                $subcategoria = $categoria->subcategorias->random();
                $marca = $categoria->marca->random();
                $modelo = $marca->modelo->random();
                $area = $areas->random();
                $fornecedor = $fornecedores->random();
                $responsavel = $tecnicos->random();
                $valor = rand(150000, 9500000);
                $vida = rand(3, 15);
                $dataAquisicao = Carbon::now()->subMonths(rand(2, 60))->startOfDay();
                $descricao = Arr::random($descricoes) . ' - ' . $marca->name . ' ' . $modelo->name;
                $regimeAmortizacao = Arr::random([
                    Ativo::REGIME_NORMAL,
                    Ativo::REGIME_NORMAL,
                    Ativo::REGIME_2_TURNOS,
                    Ativo::REGIME_LABORACAO_CONTINUA,
                ]);

                $ativo = Ativo::updateOrCreate(

                    ['etiqueta' => sprintf('ATV-%04d', $ativoSequence++)],

                    [
                        'descricao' => $descricao,
                        'categoria_id' => $categoria->id,
                        'subcategoria_id' => $subcategoria->id,
                        'marca_id' => $marca->id,
                        'modelo_id' => $modelo->id,
                        'user_id' => $responsavel->id,
                        'area_id' => $area->id,
                        'fornecedor_id' => $fornecedor->id,
                        'nivel' => Arr::random(['Baixo', 'Médio', 'Alto']),
                        'valor_aquisicao' => $valor,
                        'data_aquisicao' => $dataAquisicao->toDateString(),
                        'vida_util_anos' => $vida,
                        'valor_residual' => round($valor * 0.1, 2),
                        'metodo_depreciacao' => 'linear',
                        'regime_amortizacao' => $regimeAmortizacao,
                        'dados_especificos' => AtivoProfile::fakeData($categoria, $faker),
                        'estado' => Arr::random(['Operacional', 'Em Manutenção', 'Inativo']),
                        'status' => Arr::random(['Activo', 'Pendente', 'Inactivo']),
                        'intervalo_manutencao' => Arr::random([30, 90, 180, 365]),
                        'intervalo_tipo' => 'dias',
                        'proxima_manutencao' => Carbon::now()->addDays(rand(-10, 120))->toDateString(),
                        'manutencao_racionalizavel' => (bool) rand(0, 1),
                        'observacoes' => 'Activo gerado automaticamente para demonstração do painel administrativo.',
                    ]

                );

                $ativo->forceFill([
                    'created_at' => $dataAquisicao,
                    'updated_at' => $dataAquisicao,
                ])->saveQuietly();

                $ativos->push($ativo->fresh());
            }
        }

        $ativos->each(function (Ativo $ativo) use ($fornecedores, $tecnicos, $areas) {

            $dataCompra = Carbon::parse($ativo->data_aquisicao)->copy()->addDays(rand(0, 5));
            $compra = Compra::create([

                'fornecedor_id' => $fornecedores->random()->id,
                'data_compra' => $dataCompra->toDateString(),
                'total_compra' => $ativo->valor_aquisicao,
                'status' => Arr::random(['Entregue', 'Em Processo', 'Pendente']),
                'obs' => 'Compra associada ao ativo ' . $ativo->etiqueta,

            ]);

            $compra->forceFill(['created_at' => $dataCompra, 'updated_at' => $dataCompra])->saveQuietly();

            DetalheCompra::create([
                'compra_id' => $compra->id,
                'ativo_id' => $ativo->id,
                'descricao' => $ativo->descricao,
                'quantidade' => 1,
                'preco_unitario' => $ativo->valor_aquisicao,
                'total' => $ativo->valor_aquisicao,
                'obs' => 'Detalhe automático',
            ]);

            $dataMovimentacao = Carbon::now()->subDays(rand(5, 320));

            $movimentacao = Movimentacoe::create([
                'ativo_id' => $ativo->id,
                'area_origen_id' => $areas->random()->id,
                'area_destino_id' => $ativo->area_id,
                'data_movimentacao' => $dataMovimentacao->toDateString(),
                'motivo' => 'Redistribuição operacional do ativo ' . $ativo->etiqueta,
                'status' => Arr::random(['Concluí­da', 'Pendente', 'Em trânsito']),
            ]);

            $movimentacao->forceFill(['created_at' => $dataMovimentacao, 'updated_at' => $dataMovimentacao])->saveQuietly();

            $receita = rand(120000, 1200000);
            $custo = rand(50000, 500000);
            $dataRentabilizacao = Carbon::now()->subDays(rand(2, 300));

            $rentabilizacao = Rentabilizacao::create([

                'ativo_id' => $ativo->id,
                'tipo_rentabilizacao' => Arr::random(Rentabilizacao::tipoOptions()),
                'receita_estimada' => number_format($receita, 2, '.', ''),
                'custos_associados' => number_format($custo, 2, '.', ''),
                'roi_calculado' => number_format((($receita - $custo) / max($custo, 1)) * 100, 2, '.', ''),
                'periodo' => Arr::random(Rentabilizacao::periodoOptions()),
                'observacoes' => 'Rentabilização calculada para o painel.',
                'status' => Arr::random([
                    Rentabilizacao::STATUS_RENTAVEL,
                    Rentabilizacao::STATUS_NAO_RENTAVEL,
                    Rentabilizacao::STATUS_AUXILIAR,
                ]),

            ]);

            $rentabilizacao->forceFill(['created_at' => $dataRentabilizacao, 'updated_at' => $dataRentabilizacao])->saveQuietly();
            $dataRacionalizacao = Carbon::now()->subDays(rand(1, 300));

            $racionalizacao = Racionalizacao::create([

                'ativo_id' => $ativo->id,
                'area_id' => $ativo->area->area_id,
                'codigo' => sprintf('RAC-%04d', $ativo->id),
                'origem' => Arr::random(['Logistica', 'TI', 'Financeira', 'Operacional']),
                'proposta' => Arr::random(['Transferir', 'Substituir', 'Redistribuir', 'Desativar']),
                'motivo' => 'Racionalização sugerida após análise técnica e operacional do ativo.',
                'estado' => Arr::random(['Pendente', 'Aprovada', 'Rejeitada']),
            ]);

            $racionalizacao->forceFill(['created_at' => $dataRacionalizacao, 'updated_at' => $dataRacionalizacao])->saveQuietly();

            $statusPrograma = Arr::random(['Pendente', 'Em Andamento', 'Concluida', 'Vencida']);
            $dataProgramada = Carbon::now()->subDays(rand(0, 180));
            $dataConclusao = $statusPrograma === 'Concluida'
                ? $dataProgramada->copy()->addDays(rand(1, 20))->min(Carbon::now())
                : null;

            $programa = Programa::create([

                'ativo_id' => $ativo->id,
                'area_id' => $ativo->area->area_id,
                'user_id' => $tecnicos->random()->id,
                'tipo_manutencao' => Arr::random(['Preventiva', 'Corretiva']),
                'prioridade' => Arr::random(['Baixa', 'Media', 'Alta']),
                'data_programada' => $dataProgramada->toDateString(),
                'data_proxima' => $dataProgramada->copy()->addDays(rand(15, 120))->toDateString(),
                'data_conclusao' => $dataConclusao?->toDateString(),
                'custo' => rand(20000, 350000),
                'frequencia' => Arr::random(['Mensal', 'Trimestral', 'Semestral']),
                'descricao' => 'Programa de manutenção associado ao ativo ' . $ativo->descricao,
                'status' => $statusPrograma,

            ]);

            $programa->forceFill(['created_at' => $dataProgramada, 'updated_at' => $dataProgramada])->saveQuietly();

            $dataHistoricoInicio = Carbon::parse($programa->data_programada)->subDays(2);

            $historico = Historico::create([
                'ativo_id' => $ativo->id,
                'tipo_manutencao' => $programa->tipo_manutencao,
                'user_id' => $programa->user_id,
                'data_inicio' => $dataHistoricoInicio->toDateString(),
                'data_conclusao' => Carbon::parse($programa->data_programada)->addDays(rand(1, 7))->toDateString(),
                'custo' => rand(10000, 250000),
                'descricao_servico' => 'Histórico registado automaticamente para o ativo ' . $ativo->etiqueta,
                'observacoes' => 'Executado sem anomalias crí­ticas.',
            ]);

            $historico->forceFill(['created_at' => $dataHistoricoInicio, 'updated_at' => $dataHistoricoInicio])->saveQuietly();

        });
    }
}
