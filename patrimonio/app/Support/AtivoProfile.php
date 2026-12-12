<?php

namespace App\Support;

use App\Models\Categoria;
use Faker\Generator as Faker;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class AtivoProfile
{
    public static function profiles(): array
    {
        $currentYear = (int) now()->format('Y') + 1;

        return [
            'viatura' => [
                'title' => 'Dados da viatura',
                'aliases' => ['viaturas', 'veiculo', 'veiculos', 'frota', 'transportes'],
                'fields' => [
                    self::textField('matricula', 'Matrícula', required: true, col: 'col-md-4', placeholder: 'LD-45-67-AB', rules: ['required', 'string', 'max:30']),
                    self::textField('numero_chassi', 'Nº do Chassi', required: true, col: 'col-md-4', placeholder: 'JTFHX02P4K1234567', rules: ['required', 'string', 'max:60']),
                    self::textField('numero_motor', 'Nº do Motor', col: 'col-md-4', placeholder: '2GD-FTV987654', rules: ['nullable', 'string', 'max:60']),
                    self::numberField('ano_fabrico', 'Ano de Fabrico', col: 'col-md-3', min: 1980, max: $currentYear, rules: ['nullable', 'integer', 'min:1980', 'max:' . $currentYear]),
                    self::selectField('combustivel', 'Combustível', ['Gasolina', 'Diesel', 'Elétrico', 'Híbrido'], required: true, col: 'col-md-3', rules: ['required', 'string', 'in:Gasolina,Diesel,Elétrico,Híbrido']),
                    self::numberField('quilometragem_atual', 'Quilometragem Atual', required: true, col: 'col-md-3', suffix: 'km', min: 0, step: '0.01', rules: ['required', 'numeric', 'min:0']),
                    self::numberField('km_ultima_revisao', 'KM da Última Revisão', col: 'col-md-3', suffix: 'km', min: 0, step: '0.01', rules: ['nullable', 'numeric', 'min:0']),
                    self::dateField('data_ultima_revisao', 'Data da Última Revisão', col: 'col-md-4', rules: ['nullable', 'date']),
                    self::numberField('proxima_revisao_km', 'Próxima Revisão por KM', col: 'col-md-4', suffix: 'km', min: 0, step: '0.01', rules: ['nullable', 'numeric', 'min:0']),
                    self::dateField('proxima_revisao_data', 'Próxima Revisão por Data', col: 'col-md-4', rules: ['nullable', 'date']),
                    self::textField('seguradora', 'Seguradora', col: 'col-md-4', placeholder: 'ENSA', rules: ['nullable', 'string', 'max:120']),
                    self::textField('apolice_seguro', 'Nº da Apólice', col: 'col-md-4', placeholder: 'AP-2026-99881', rules: ['nullable', 'string', 'max:80']),
                    self::dateField('validade_seguro', 'Validade do Seguro', col: 'col-md-4', rules: ['nullable', 'date']),
                    self::dateField('validade_inspecao', 'Validade da Inspeção', col: 'col-md-4', rules: ['nullable', 'date']),
                ],
            ],
            'informatica' => [
                'title' => 'Dados do equipamento informático',
                'aliases' => ['informatica', 'ti', 'tecnologia', 'equipamentos de informatica'],
                'fields' => [
                    self::textField('numero_serie', 'Número de Série', required: true, col: 'col-md-4', rules: ['required', 'string', 'max:80']),
                    self::textField('processador', 'Processador', col: 'col-md-4', rules: ['nullable', 'string', 'max:120']),
                    self::numberField('memoria_ram', 'Memória RAM', col: 'col-md-4', suffix: 'GB', min: 1, step: '1', rules: ['nullable', 'integer', 'min:1']),
                    self::numberField('armazenamento', 'Armazenamento', col: 'col-md-4', suffix: 'GB', min: 1, step: '1', rules: ['nullable', 'integer', 'min:1']),
                    self::textField('sistema_operativo', 'Sistema Operativo', col: 'col-md-4', rules: ['nullable', 'string', 'max:120']),
                    self::dateField('fim_garantia', 'Fim da Garantia', col: 'col-md-4', rules: ['nullable', 'date']),
                ],
            ],
            'mobiliario' => [
                'title' => 'Dados do mobiliário',
                'aliases' => ['mobiliario', 'moveis', 'moveis corporativos'],
                'fields' => [
                    self::textField('material', 'Material', required: true, col: 'col-md-4', rules: ['required', 'string', 'max:120']),
                    self::textField('cor', 'Cor', col: 'col-md-4', rules: ['nullable', 'string', 'max:60']),
                    self::textField('dimensoes', 'Dimensões', col: 'col-md-4', placeholder: '120x60x75 cm', rules: ['nullable', 'string', 'max:80']),
                    self::numberField('peso', 'Peso', col: 'col-md-4', suffix: 'kg', min: 0, step: '0.01', rules: ['nullable', 'numeric', 'min:0']),
                    self::textField('capacidade', 'Capacidade', col: 'col-md-8', placeholder: '4 gavetas / 6 lugares / 200 kg', rules: ['nullable', 'string', 'max:120']),
                ],
            ],
            'industrial' => [
                'title' => 'Dados do equipamento industrial',
                'aliases' => ['industrial', 'maquina', 'maquinas', 'equipamento industrial', 'maquinas e equipamentos industriais'],
                'fields' => [
                    self::textField('numero_serie', 'Número de Série', required: true, col: 'col-md-4', rules: ['required', 'string', 'max:80']),
                    self::numberField('horas_uso', 'Horas de Uso', col: 'col-md-4', suffix: 'h', min: 0, step: '0.01', rules: ['nullable', 'numeric', 'min:0']),
                    self::textField('capacidade_operacional', 'Capacidade Operacional', col: 'col-md-4', placeholder: '2.5 toneladas', rules: ['nullable', 'string', 'max:120']),
                    self::textField('tensao', 'Tensão', col: 'col-md-4', placeholder: '220V / 380V', rules: ['nullable', 'string', 'max:40']),
                    self::dateField('ultima_calibracao', 'Última Calibração', col: 'col-md-4', rules: ['nullable', 'date']),
                    self::dateField('proxima_calibracao', 'Próxima Calibração', col: 'col-md-4', rules: ['nullable', 'date']),
                ],
            ],
            'escritorio' => [
                'title' => 'Dados do equipamento de escritório',
                'aliases' => ['equipamentos de escritorio', 'escritorio', 'equipamento de escritorio'],
                'fields' => [
                    self::textField('numero_serie', 'Número de Série', col: 'col-md-4', rules: ['nullable', 'string', 'max:80']),
                    self::textField('local_instalacao', 'Local de Instalação', col: 'col-md-4', rules: ['nullable', 'string', 'max:120']),
                    self::numberField('volume_mensal', 'Volume Médio Mensal', col: 'col-md-4', suffix: 'un.', min: 0, step: '1', rules: ['nullable', 'integer', 'min:0']),
                    self::textField('contrato_manutencao', 'Contrato de Manutenção', col: 'col-md-6', placeholder: 'CT-2026-OF-01', rules: ['nullable', 'string', 'max:80']),
                    self::dateField('fim_garantia', 'Fim da Garantia', col: 'col-md-3', rules: ['nullable', 'date']),
                    self::selectField('estado_operacional', 'Estado Operacional', ['Operacional', 'Standby', 'Em Reparação'], col: 'col-md-3', rules: ['nullable', 'string', 'in:Operacional,Standby,Em Reparação']),
                ],
            ],
            'eletronico' => [
                'title' => 'Dados do equipamento eletrónico',
                'aliases' => ['equipamentos eletronicos', 'eletronico', 'eletronicos', 'multimedia'],
                'fields' => [
                    self::textField('numero_serie', 'Número de Série', required: true, col: 'col-md-4', rules: ['required', 'string', 'max:80']),
                    self::textField('resolucao', 'Resolução / Especificação', col: 'col-md-4', placeholder: '4K / Full HD / 12 MP', rules: ['nullable', 'string', 'max:120']),
                    self::textField('conectividade', 'Conectividade', col: 'col-md-4', placeholder: 'HDMI, Wi‑Fi, Bluetooth', rules: ['nullable', 'string', 'max:120']),
                    self::numberField('potencia', 'Potência', col: 'col-md-3', suffix: 'W', min: 0, step: '0.01', rules: ['nullable', 'numeric', 'min:0']),
                    self::textField('tensao', 'Tensão', col: 'col-md-3', placeholder: '220V', rules: ['nullable', 'string', 'max:40']),
                    self::dateField('fim_garantia', 'Fim da Garantia', col: 'col-md-3', rules: ['nullable', 'date']),
                    self::selectField('estado_operacional', 'Estado Operacional', ['Operacional', 'Standby', 'Em Reparação'], col: 'col-md-3', rules: ['nullable', 'string', 'in:Operacional,Standby,Em Reparação']),
                ],
            ],
            'ferramenta' => [
                'title' => 'Dados da ferramenta',
                'aliases' => ['ferramentas', 'ferramenta', 'equipamentos de medicao'],
                'fields' => [
                    self::textField('codigo_kit', 'Código / Referência', required: true, col: 'col-md-4', rules: ['required', 'string', 'max:80']),
                    self::selectField('tipo_acionamento', 'Tipo de Acionamento', ['Manual', 'Elétrico', 'Pneumático', 'Hidráulico'], col: 'col-md-4', rules: ['nullable', 'string', 'in:Manual,Elétrico,Pneumático,Hidráulico']),
                    self::textField('especificacao', 'Especificação Técnica', col: 'col-md-4', placeholder: '13 mm / 750 W / CAT III', rules: ['nullable', 'string', 'max:120']),
                    self::textField('tensao', 'Tensão', col: 'col-md-3', placeholder: '220V', rules: ['nullable', 'string', 'max:40']),
                    self::dateField('ultima_calibracao', 'Última Calibração', col: 'col-md-3', rules: ['nullable', 'date']),
                    self::dateField('proxima_calibracao', 'Próxima Calibração', col: 'col-md-3', rules: ['nullable', 'date']),
                    self::textField('local_armazenamento', 'Local de Armazenamento', col: 'col-md-3', rules: ['nullable', 'string', 'max:120']),
                ],
            ],
            'seguranca' => [
                'title' => 'Dados do equipamento de segurança',
                'aliases' => ['equipamentos de seguranca', 'seguranca', 'seguranca patrimonial'],
                'fields' => [
                    self::textField('numero_serie', 'Número de Série', col: 'col-md-4', rules: ['nullable', 'string', 'max:80']),
                    self::textField('cobertura', 'Cobertura / Área', col: 'col-md-4', placeholder: 'Receção / Armazém / Piso 2', rules: ['nullable', 'string', 'max:120']),
                    self::selectField('tipo_certificacao', 'Tipo de Certificação', ['Obrigatória', 'Interna', 'Sem certificação'], col: 'col-md-4', rules: ['nullable', 'string', 'in:Obrigatória,Interna,Sem certificação']),
                    self::dateField('validade_certificacao', 'Validade da Certificação', col: 'col-md-4', rules: ['nullable', 'date']),
                    self::dateField('ultima_inspecao', 'Última Inspeção', col: 'col-md-4', rules: ['nullable', 'date']),
                    self::dateField('proxima_inspecao', 'Próxima Inspeção', col: 'col-md-4', rules: ['nullable', 'date']),
                ],
            ],
            'medico' => [
                'title' => 'Dados do equipamento médico',
                'aliases' => ['equipamentos medicos', 'medico', 'medicos', 'equipamento clinico'],
                'fields' => [
                    self::textField('numero_serie', 'Número de Série', required: true, col: 'col-md-4', rules: ['required', 'string', 'max:80']),
                    self::textField('area_clinica', 'Área Clínica', col: 'col-md-4', placeholder: 'Urgência / Imagiologia / Consulta', rules: ['nullable', 'string', 'max:120']),
                    self::textField('classe_risco', 'Classe de Risco', col: 'col-md-4', placeholder: 'I / IIa / IIb / III', rules: ['nullable', 'string', 'max:40']),
                    self::dateField('ultima_calibracao', 'Última Calibração', col: 'col-md-4', rules: ['nullable', 'date']),
                    self::dateField('proxima_calibracao', 'Próxima Calibração', col: 'col-md-4', rules: ['nullable', 'date']),
                    self::dateField('validade_licenca', 'Validade da Licença', col: 'col-md-4', rules: ['nullable', 'date']),
                ],
            ],
            'imovel' => [
                'title' => 'Dados do imóvel / infraestrutura',
                'aliases' => ['imoveis', 'imovel', 'infraestruturas', 'imoveis e infraestruturas'],
                'fields' => [
                    self::numberField('area_total_m2', 'Área Total', required: true, col: 'col-md-3', suffix: 'm²', min: 1, step: '0.01', rules: ['required', 'numeric', 'min:1']),
                    self::selectField('tipo_estrutura', 'Tipo de Estrutura', ['Edifício', 'Escritório', 'Armazém', 'Loja', 'Instalação Técnica'], col: 'col-md-3', rules: ['nullable', 'string', 'in:Edifício,Escritório,Armazém,Loja,Instalação Técnica']),
                    self::numberField('numero_pisos', 'Nº de Pisos', col: 'col-md-3', min: 0, step: '1', rules: ['nullable', 'integer', 'min:0']),
                    self::textField('matricula_imovel', 'Matrícula / Registo', col: 'col-md-3', rules: ['nullable', 'string', 'max:80']),
                    self::dateField('data_ultima_vistoria', 'Última Vistoria', col: 'col-md-4', rules: ['nullable', 'date']),
                    self::dateField('data_proxima_vistoria', 'Próxima Vistoria', col: 'col-md-4', rules: ['nullable', 'date']),
                    self::textField('localizacao_legal', 'Identificação Legal', col: 'col-md-4', rules: ['nullable', 'string', 'max:150']),
                ],
            ],
            'comunicacao' => [
                'title' => 'Dados do equipamento de comunicação',
                'aliases' => ['equipamentos de comunicacao', 'comunicacao', 'rede', 'telecomunicacoes'],
                'fields' => [
                    self::textField('numero_serie', 'Número de Série', required: true, col: 'col-md-4', rules: ['required', 'string', 'max:80']),
                    self::textField('mac_address', 'MAC Address', col: 'col-md-4', placeholder: '00:1A:2B:3C:4D:5E', rules: ['nullable', 'string', 'max:32']),
                    self::textField('ip_gestao', 'IP de Gestão', col: 'col-md-4', placeholder: '192.168.1.10', rules: ['nullable', 'ip']),
                    self::textField('throughput', 'Capacidade / Throughput', col: 'col-md-4', placeholder: '1 Gbps / 300 Mbps', rules: ['nullable', 'string', 'max:60']),
                    self::selectField('protocolo', 'Protocolo / Geração', ['Analógico', 'Digital', '4G', '5G', 'Wi‑Fi 6'], col: 'col-md-4', rules: ['nullable', 'string', 'in:Analógico,Digital,4G,5G,Wi‑Fi 6']),
                    self::dateField('fim_garantia', 'Fim da Garantia', col: 'col-md-4', rules: ['nullable', 'date']),
                ],
            ],
            'energia' => [
                'title' => 'Dados do equipamento de energia',
                'aliases' => ['equipamentos de energia', 'energia', 'sistema energetico'],
                'fields' => [
                    self::textField('numero_serie', 'Número de Série', col: 'col-md-4', rules: ['nullable', 'string', 'max:80']),
                    self::numberField('potencia_nominal', 'Potência Nominal', required: true, col: 'col-md-4', suffix: 'kVA', min: 0, step: '0.01', rules: ['required', 'numeric', 'min:0']),
                    self::numberField('autonomia', 'Autonomia', col: 'col-md-4', suffix: 'h', min: 0, step: '0.01', rules: ['nullable', 'numeric', 'min:0']),
                    self::numberField('capacidade_bateria', 'Capacidade da Bateria', col: 'col-md-4', suffix: 'Ah', min: 0, step: '0.01', rules: ['nullable', 'numeric', 'min:0']),
                    self::textField('tensao', 'Tensão', col: 'col-md-4', placeholder: '24V / 48V / 220V', rules: ['nullable', 'string', 'max:40']),
                    self::dateField('proxima_manutencao_energia', 'Próxima Manutenção', col: 'col-md-4', rules: ['nullable', 'date']),
                ],
            ],
            'operacional' => [
                'title' => 'Dados do activo operacional',
                'aliases' => ['ativos operacionais', 'operacional', 'equipamento de campo', 'equipamentos de logistica'],
                'fields' => [
                    self::textField('numero_serie', 'Número de Série', col: 'col-md-4', rules: ['nullable', 'string', 'max:80']),
                    self::textField('local_operacao', 'Local de Operação', required: true, col: 'col-md-4', rules: ['required', 'string', 'max:120']),
                    self::textField('capacidade_operacional', 'Capacidade Operacional', col: 'col-md-4', placeholder: '2 toneladas / 500 un/h', rules: ['nullable', 'string', 'max:120']),
                    self::numberField('horas_uso', 'Horas de Uso', col: 'col-md-4', suffix: 'h', min: 0, step: '0.01', rules: ['nullable', 'numeric', 'min:0']),
                    self::dateField('ultima_inspecao', 'Última Inspeção', col: 'col-md-4', rules: ['nullable', 'date']),
                    self::dateField('proxima_inspecao', 'Próxima Inspeção', col: 'col-md-4', rules: ['nullable', 'date']),
                ],
            ],
            'material' => [
                'title' => 'Dados de materiais e utensílios',
                'aliases' => ['materiais e utensilios', 'material', 'utensilios'],
                'fields' => [
                    self::textField('material', 'Material', col: 'col-md-4', rules: ['nullable', 'string', 'max:120']),
                    self::textField('dimensoes', 'Dimensões', col: 'col-md-4', placeholder: '60x40x35 cm', rules: ['nullable', 'string', 'max:80']),
                    self::textField('capacidade', 'Capacidade', col: 'col-md-4', placeholder: '120 L / 50 kg / 20 unidades', rules: ['nullable', 'string', 'max:120']),
                    self::textField('local_armazenamento', 'Local de Armazenamento', col: 'col-md-6', rules: ['nullable', 'string', 'max:120']),
                    self::selectField('estado_conservacao', 'Estado de Conservação', ['Novo', 'Bom', 'Regular', 'Desgastado'], col: 'col-md-6', rules: ['nullable', 'string', 'in:Novo,Bom,Regular,Desgastado']),
                ],
            ],
            'outros' => [
                'title' => 'Dados adicionais do Activo',
                'aliases' => ['outros ativos', 'outros', 'diversos', 'bens diversos'],
                'fields' => [
                    self::textField('referencia_interna', 'Referência Interna', col: 'col-md-4', rules: ['nullable', 'string', 'max:80']),
                    self::textField('classificacao_interna', 'Classificação Interna', col: 'col-md-4', rules: ['nullable', 'string', 'max:120']),
                    self::textField('origem_ativo', 'Origem do Activo', col: 'col-md-4', placeholder: 'Doação / Projeto / Aquisição especial', rules: ['nullable', 'string', 'max:120']),
                    self::textareaField('detalhe_tecnico', 'Detalhe Técnico', col: 'col-md-12', placeholder: 'Especificações ou observações complementares do activo.', rules: ['nullable', 'string']),
                ],
            ],
        ];
    }

    public static function frontendProfiles(): array
    {
        return collect(self::profiles())
            ->map(function (array $profile) {
                $profile['fields'] = collect($profile['fields'])
                    ->map(fn (array $field) => Arr::except($field, ['rules']))
                    ->values()
                    ->all();

                return $profile;
            })
            ->all();
    }

    public static function profileKeyForCategoria(Categoria|string|null $categoria): ?string
    {
        $catalogKey = PatrimonioCatalog::profileKey($categoria);

        if ($catalogKey) {
            return $catalogKey;
        }

        return self::resolveKey($categoria instanceof Categoria ? $categoria->name : $categoria);
    }

    public static function forCategoria(Categoria|string|null $categoria): ?array
    {
        $key = self::profileKeyForCategoria($categoria);

        return $key ? self::profiles()[$key] ?? null : null;
    }

    public static function fieldsForCategoria(Categoria|string|null $categoria): array
    {
        return self::forCategoria($categoria)['fields'] ?? [];
    }

    public static function validationRulesForCategoria(Categoria|string|null $categoria): array
    {
        $rules = [];

        foreach (self::fieldsForCategoria($categoria) as $field) {
            $rules['dados_especificos.' . $field['name']] = $field['rules'] ?? ['nullable'];
        }

        return $rules;
    }

    public static function sanitize(Categoria|string|null $categoria, array $dados = []): array
    {
        $limpos = [];

        foreach (self::fieldsForCategoria($categoria) as $field) {
            $name = $field['name'];

            if (!array_key_exists($name, $dados)) {
                continue;
            }

            $value = $dados[$name];

            if ($value === '' || $value === null) {
                continue;
            }

            $limpos[$name] = $value;
        }

        return $limpos;
    }

    public static function displayRows(Categoria|string|null $categoria, array $dados = []): array
    {
        return collect(self::fieldsForCategoria($categoria))
            ->map(function (array $field) use ($dados) {
                $value = $dados[$field['name']] ?? null;

                if ($value === null || $value === '') {
                    return null;
                }

                return [
                    'label' => $field['label'],
                    'value' => self::humanizeValue($field, $value),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    public static function fakeData(Categoria|string|null $categoria, Faker $faker): array
    {
        return match (self::profileKeyForCategoria($categoria)) {
            'viatura' => self::fakeViaturaData($faker),
            'informatica' => self::fakeInformaticaData($faker),
            'mobiliario' => self::fakeMobiliarioData($faker),
            'industrial' => self::fakeIndustrialData($faker),
            'escritorio' => self::fakeEscritorioData($faker),
            'eletronico' => self::fakeEletronicoData($faker),
            'ferramenta' => self::fakeFerramentaData($faker),
            'seguranca' => self::fakeSegurancaData($faker),
            'medico' => self::fakeMedicoData($faker),
            'imovel' => self::fakeImovelData($faker),
            'comunicacao' => self::fakeComunicacaoData($faker),
            'energia' => self::fakeEnergiaData($faker),
            'operacional' => self::fakeOperacionalData($faker),
            'material' => self::fakeMaterialData($faker),
            'outros' => self::fakeOutrosData($faker),
            default => [],
        };
    }

    protected static function humanizeValue(array $field, mixed $value): string
    {
        if (($field['type'] ?? null) === 'date') {
            try {
                return Carbon::parse($value)->format('d/m/Y');
            } catch (\Throwable) {
                return (string) $value;
            }
        }

        if (isset($field['options'])) {
            foreach ($field['options'] as $option) {
                if (is_array($option) && (string) ($option['value'] ?? '') === (string) $value) {
                    $value = $option['label'] ?? $value;
                    break;
                }

                if (!is_array($option) && (string) $option === (string) $value) {
                    break;
                }
            }
        }

        if (isset($field['suffix']) && is_numeric($value)) {
            return number_format((float) $value, 2, ',', '.') . ' ' . $field['suffix'];
        }

        return (string) $value;
    }

    protected static function resolveKey(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        $normalized = self::normalize($value);
        $profiles = self::profiles();

        if (isset($profiles[$normalized])) {
            return $normalized;
        }

        foreach ($profiles as $key => $profile) {
            $aliases = collect($profile['aliases'] ?? [])->map(fn ($alias) => self::normalize($alias))->all();

            if ($normalized === self::normalize($key) || in_array($normalized, $aliases, true)) {
                return $key;
            }
        }

        return null;
    }

    protected static function normalize(string $value): string
    {
        $normalized = Str::of(Str::ascii($value))
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '_')
            ->trim('_')
            ->toString();

        if (Str::endsWith($normalized, 's')) {
            $singular = Str::singular($normalized);
            if (!empty($singular)) {
                $normalized = $singular;
            }
        }

        return $normalized;
    }

    protected static function fakeViaturaData(Faker $faker): array
    {
        $quilometragem = $faker->numberBetween(5000, 180000);
        $ultimaRevisaoKm = max($quilometragem - $faker->numberBetween(1000, 12000), 0);
        $ultimaRevisaoData = $faker->dateTimeBetween('-8 months', '-10 days');

        return [
            'matricula' => strtoupper($faker->bothify('??-##-##-??')),
            'numero_chassi' => strtoupper($faker->bothify('JTF####?#?#######')),
            'numero_motor' => strtoupper($faker->bothify('ENG-######')),
            'ano_fabrico' => $faker->numberBetween((int) now()->format('Y') - 10, (int) now()->format('Y')),
            'combustivel' => $faker->randomElement(['Gasolina', 'Diesel', 'Híbrido']),
            'quilometragem_atual' => $quilometragem,
            'km_ultima_revisao' => $ultimaRevisaoKm,
            'data_ultima_revisao' => $ultimaRevisaoData->format('Y-m-d'),
            'proxima_revisao_km' => $quilometragem + $faker->numberBetween(5000, 15000),
            'proxima_revisao_data' => $faker->dateTimeBetween('+1 month', '+8 months')->format('Y-m-d'),
            'seguradora' => $faker->randomElement(['ENSA', 'Nossa Seguros', 'Sanlam', 'Fortaleza']),
            'apolice_seguro' => strtoupper($faker->bothify('AP-####-#####')),
            'validade_seguro' => $faker->dateTimeBetween('+1 month', '+12 months')->format('Y-m-d'),
            'validade_inspecao' => $faker->dateTimeBetween('+1 month', '+12 months')->format('Y-m-d'),
        ];
    }

    protected static function fakeInformaticaData(Faker $faker): array
    {
        return [
            'numero_serie' => strtoupper($faker->bothify('SN-####-????')),
            'processador' => $faker->randomElement(['Intel Core i5', 'Intel Core i7', 'AMD Ryzen 5', 'AMD Ryzen 7']),
            'memoria_ram' => $faker->randomElement([8, 16, 32, 64]),
            'armazenamento' => $faker->randomElement([256, 512, 1024, 2048]),
            'sistema_operativo' => $faker->randomElement(['Windows 11 Pro', 'Ubuntu 24.04', 'Windows Server 2022']),
            'fim_garantia' => $faker->dateTimeBetween('+2 months', '+24 months')->format('Y-m-d'),
        ];
    }

    protected static function fakeMobiliarioData(Faker $faker): array
    {
        return [
            'material' => $faker->randomElement(['Madeira', 'Metal', 'Alumínio', 'MDF']),
            'cor' => $faker->randomElement(['Preto', 'Cinza', 'Branco', 'Castanho']),
            'dimensoes' => $faker->randomElement(['120x60x75 cm', '150x70x75 cm', '90x45x180 cm']),
            'peso' => $faker->randomFloat(2, 8, 120),
            'capacidade' => $faker->randomElement(['4 gavetas', '6 lugares', '120 kg', '10 pastas']),
        ];
    }

    protected static function fakeIndustrialData(Faker $faker): array
    {
        return [
            'numero_serie' => strtoupper($faker->bothify('IND-####-????')),
            'horas_uso' => $faker->numberBetween(200, 15000),
            'capacidade_operacional' => $faker->randomElement(['2.5 toneladas', '220 kVA', '500 L/min']),
            'tensao' => $faker->randomElement(['220V', '380V', '440V']),
            'ultima_calibracao' => $faker->dateTimeBetween('-10 months', '-10 days')->format('Y-m-d'),
            'proxima_calibracao' => $faker->dateTimeBetween('+1 month', '+12 months')->format('Y-m-d'),
        ];
    }

    protected static function fakeEscritorioData(Faker $faker): array
    {
        return [
            'numero_serie' => strtoupper($faker->optional()->bothify('OFF-####-??')),
            'local_instalacao' => $faker->randomElement(['Receção', 'Financeiro', 'Secretariado', 'Arquivo']),
            'volume_mensal' => $faker->numberBetween(100, 12000),
            'contrato_manutencao' => strtoupper($faker->bothify('CT-OF-####')),
            'fim_garantia' => $faker->dateTimeBetween('+1 month', '+18 months')->format('Y-m-d'),
            'estado_operacional' => $faker->randomElement(['Operacional', 'Standby', 'Em Reparação']),
        ];
    }

    protected static function fakeEletronicoData(Faker $faker): array
    {
        return [
            'numero_serie' => strtoupper($faker->bothify('ELT-####-????')),
            'resolucao' => $faker->randomElement(['Full HD', '4K', '12 MP', '7000 lumens']),
            'conectividade' => $faker->randomElement(['HDMI, USB', 'Wi‑Fi, Bluetooth', 'LAN, HDMI']),
            'potencia' => $faker->numberBetween(50, 2500),
            'tensao' => $faker->randomElement(['110V', '220V']),
            'fim_garantia' => $faker->dateTimeBetween('+1 month', '+18 months')->format('Y-m-d'),
            'estado_operacional' => $faker->randomElement(['Operacional', 'Standby', 'Em Reparação']),
        ];
    }

    protected static function fakeFerramentaData(Faker $faker): array
    {
        return [
            'codigo_kit' => strtoupper($faker->bothify('KIT-####-??')),
            'tipo_acionamento' => $faker->randomElement(['Manual', 'Elétrico', 'Pneumático', 'Hidráulico']),
            'especificacao' => $faker->randomElement(['13 mm / 750 W', 'CAT III 600V', '125 mm']),
            'tensao' => $faker->randomElement(['110V', '220V']),
            'ultima_calibracao' => $faker->dateTimeBetween('-6 months', '-10 days')->format('Y-m-d'),
            'proxima_calibracao' => $faker->dateTimeBetween('+1 month', '+12 months')->format('Y-m-d'),
            'local_armazenamento' => $faker->randomElement(['Oficina', 'Armazém Técnico', 'Viatura de Intervenção']),
        ];
    }

    protected static function fakeSegurancaData(Faker $faker): array
    {
        return [
            'numero_serie' => strtoupper($faker->optional()->bothify('SEG-####-??')),
            'cobertura' => $faker->randomElement(['Receção', 'Armazém', 'Corredor Principal', 'Perímetro']),
            'tipo_certificacao' => $faker->randomElement(['Obrigatória', 'Interna', 'Sem certificação']),
            'validade_certificacao' => $faker->dateTimeBetween('+1 month', '+12 months')->format('Y-m-d'),
            'ultima_inspecao' => $faker->dateTimeBetween('-8 months', '-7 days')->format('Y-m-d'),
            'proxima_inspecao' => $faker->dateTimeBetween('+1 month', '+8 months')->format('Y-m-d'),
        ];
    }

    protected static function fakeMedicoData(Faker $faker): array
    {
        return [
            'numero_serie' => strtoupper($faker->bothify('MED-####-??')),
            'area_clinica' => $faker->randomElement(['Urgência', 'Consulta', 'Internamento', 'Imagiologia']),
            'classe_risco' => $faker->randomElement(['I', 'IIa', 'IIb', 'III']),
            'ultima_calibracao' => $faker->dateTimeBetween('-10 months', '-10 days')->format('Y-m-d'),
            'proxima_calibracao' => $faker->dateTimeBetween('+1 month', '+12 months')->format('Y-m-d'),
            'validade_licenca' => $faker->dateTimeBetween('+2 months', '+18 months')->format('Y-m-d'),
        ];
    }

    protected static function fakeImovelData(Faker $faker): array
    {
        return [
            'area_total_m2' => $faker->randomFloat(2, 80, 5000),
            'tipo_estrutura' => $faker->randomElement(['Edifício', 'Escritório', 'Armazém', 'Loja', 'Instalação Técnica']),
            'numero_pisos' => $faker->numberBetween(0, 8),
            'matricula_imovel' => strtoupper($faker->bothify('IMO-####-??')),
            'data_ultima_vistoria' => $faker->dateTimeBetween('-12 months', '-15 days')->format('Y-m-d'),
            'data_proxima_vistoria' => $faker->dateTimeBetween('+1 month', '+12 months')->format('Y-m-d'),
            'localizacao_legal' => $faker->randomElement(['Lote 12 / Bloco A', 'Zona Industrial / Armazém 4', 'Talatona / Piso 2']),
        ];
    }

    protected static function fakeComunicacaoData(Faker $faker): array
    {
        return [
            'numero_serie' => strtoupper($faker->bothify('COM-####-??')),
            'mac_address' => strtoupper($faker->bothify('##:##:##:##:##:##')),
            'ip_gestao' => $faker->ipv4(),
            'throughput' => $faker->randomElement(['300 Mbps', '1 Gbps', '10 Gbps']),
            'protocolo' => $faker->randomElement(['Analógico', 'Digital', '4G', '5G', 'Wi‑Fi 6']),
            'fim_garantia' => $faker->dateTimeBetween('+1 month', '+24 months')->format('Y-m-d'),
        ];
    }

    protected static function fakeEnergiaData(Faker $faker): array
    {
        return [
            'numero_serie' => strtoupper($faker->optional()->bothify('NRG-####-??')),
            'potencia_nominal' => $faker->randomFloat(2, 1, 500),
            'autonomia' => $faker->randomFloat(2, 1, 24),
            'capacidade_bateria' => $faker->randomFloat(2, 40, 1200),
            'tensao' => $faker->randomElement(['12V', '24V', '48V', '220V']),
            'proxima_manutencao_energia' => $faker->dateTimeBetween('+1 month', '+9 months')->format('Y-m-d'),
        ];
    }

    protected static function fakeOperacionalData(Faker $faker): array
    {
        return [
            'numero_serie' => strtoupper($faker->optional()->bothify('OPR-####-??')),
            'local_operacao' => $faker->randomElement(['Campo Norte', 'Armazém Central', 'Linha 2', 'Base Logística']),
            'capacidade_operacional' => $faker->randomElement(['2 toneladas', '500 un/h', '30 pallets']),
            'horas_uso' => $faker->randomFloat(2, 10, 20000),
            'ultima_inspecao' => $faker->dateTimeBetween('-9 months', '-5 days')->format('Y-m-d'),
            'proxima_inspecao' => $faker->dateTimeBetween('+1 month', '+8 months')->format('Y-m-d'),
        ];
    }

    protected static function fakeMaterialData(Faker $faker): array
    {
        return [
            'material' => $faker->randomElement(['Plástico', 'Metal', 'Aço Galvanizado', 'Fibra']),
            'dimensoes' => $faker->randomElement(['60x40x35 cm', '120x50x180 cm', '90x60x90 cm']),
            'capacidade' => $faker->randomElement(['120 L', '50 kg', '20 unidades', '4 níveis']),
            'local_armazenamento' => $faker->randomElement(['Armazém A', 'Oficina', 'Corredor Logístico']),
            'estado_conservacao' => $faker->randomElement(['Novo', 'Bom', 'Regular', 'Desgastado']),
        ];
    }

    protected static function fakeOutrosData(Faker $faker): array
    {
        return [
            'referencia_interna' => strtoupper($faker->bothify('REF-####-??')),
            'classificacao_interna' => $faker->randomElement(['Especial', 'Temporário', 'Projeto', 'Diverso']),
            'origem_ativo' => $faker->randomElement(['Doação', 'Aquisição especial', 'Projeto', 'Transferência interna']),
            'detalhe_tecnico' => $faker->sentence(12),
        ];
    }

    protected static function textField(string $name, string $label, bool $required = false, string $col = 'col-md-4', ?string $placeholder = null, array $rules = ['nullable', 'string', 'max:255']): array
    {
        return [
            'name' => $name,
            'label' => $label,
            'type' => 'text',
            'required' => $required,
            'col' => $col,
            'placeholder' => $placeholder,
            'rules' => $rules,
        ];
    }

    protected static function textareaField(string $name, string $label, bool $required = false, string $col = 'col-md-12', ?string $placeholder = null, array $rules = ['nullable', 'string'], int $rows = 2): array
    {
        return [
            'name' => $name,
            'label' => $label,
            'type' => 'textarea',
            'required' => $required,
            'col' => $col,
            'placeholder' => $placeholder,
            'rows' => $rows,
            'rules' => $rules,
        ];
    }

    protected static function numberField(string $name, string $label, bool $required = false, string $col = 'col-md-4', ?string $suffix = null, int|float|null $min = null, int|float|null $max = null, string|int|float|null $step = null, array $rules = ['nullable', 'numeric']): array
    {
        return [
            'name' => $name,
            'label' => $label,
            'type' => 'number',
            'required' => $required,
            'col' => $col,
            'suffix' => $suffix,
            'min' => $min,
            'max' => $max,
            'step' => $step,
            'rules' => $rules,
        ];
    }

    protected static function dateField(string $name, string $label, bool $required = false, string $col = 'col-md-4', array $rules = ['nullable', 'date']): array
    {
        return [
            'name' => $name,
            'label' => $label,
            'type' => 'date',
            'required' => $required,
            'col' => $col,
            'rules' => $rules,
        ];
    }

    protected static function selectField(string $name, string $label, array $options, bool $required = false, string $col = 'col-md-4', array $rules = ['nullable', 'string']): array
    {
        return [
            'name' => $name,
            'label' => $label,
            'type' => 'select',
            'required' => $required,
            'col' => $col,
            'options' => $options,
            'rules' => $rules,
        ];
    }
}
