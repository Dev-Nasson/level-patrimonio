<?php

namespace App\Support;

use App\Models\Categoria;
use Illuminate\Support\Arr;

class PatrimonioCatalog {

    public static function categories(): array {

        return [


            'Informática' => [

                'profile_key' => 'informatica',
                'subcategorias' => ['Computadores', 'Laptops', 'Monitores', 'Impressoras', 'Scanners', 'Servidores', 'UPS'],
                'marcas' => [
                    'Dell' => ['Latitude 5440', 'OptiPlex 7010', 'PowerEdge R550'],
                    'HP' => ['EliteBook 840', 'ProDesk 400', 'LaserJet Pro M404'],
                    'Lenovo' => ['ThinkPad T14', 'ThinkCentre M70', 'ThinkSystem SR250'],
                    'APC' => ['Smart-UPS 1500'],
                ],

                'descricoes' => [
                    'Equipamento informático de apoio às operações administrativas.',
                    'Activo tecnológico alocado à infraestrutura interna.',
                    'Equipamento de TI destinado à produtividade e suporte operacional.',
                ],
            ],

            'Mobiliário' => [
                'profile_key' => 'mobiliario',
                'subcategorias' => ['Mesas', 'Cadeiras', 'Armários', 'Estantes', 'Balcões', 'Gaveteiros'],
                'marcas' => [
                    'IKEA' => ['Bekant', 'Markus', 'Galant'],
                    'Kinnarps' => ['Office Desk Pro', 'Storage Plus', 'Ergo Chair'],
                    'Herman Miller' => ['Aeron', 'Sayl'],
                ],
                'descricoes' => [
                    'Mobiliário corporativo para postos de trabalho e áreas comuns.',
                    'Item de mobiliário afeto ao espaço administrativo.',
                    'Mobiliário utilizado para organização e suporte operacional.',
                ],
            ],

            'Equipamentos de Escritório' => [
                'profile_key' => 'escritorio',
                'subcategorias' => ['Fotocopiadoras', 'Calculadoras', 'Telefones Fixos', 'Trituradores de Papel', 'Encadernadoras'],
                'marcas' => [
                    'Canon' => ['imageRUNNER 2425','Pixma G3410'],
                    'Brother' => ['MFC-L6900DW','HL-L5100DN'],
                    'Panasonic' => ['KX-TS880', 'KX-T7730'],
                ],

                'descricoes' => [
                    'Equipamento de escritório utilizado em rotinas administrativas.',
                    'Activo de apoio documental e operacional do escritório.',
                    'Equipamento administrativo para processamento e arquivo.',
                ],

            ],

            'Equipamentos Eletrónicos' => [
                'profile_key' => 'eletronico',
                'subcategorias' => ['Televisores', 'Projetores', 'Sistemas de Som', 'Câmaras', 'Tablets', 'Ecrãs Digitais'],
                'marcas' => [
                    'Samsung' => ['Smart Signage QMC', 'Galaxy Tab S9'],
                    'LG' => ['55UR640S', 'CineBeam PF50KS'],
                    'Sony' => ['Alpha ZV-E10', 'Bravia X80K'],
                    'Epson' => ['PowerLite L260F'],
                ],
                'descricoes' => [
                    'Equipamento eletrónico usado em apresentações e comunicação visual.',
                    'Activo eletrónico alocado a suporte multimédia e audiovisual.',
                    'Equipamento eletrónico de apoio institucional.',
                ],
            ],

            'Viaturas' => [
                'profile_key' => 'viatura',
                'subcategorias' => ['Automóveis', 'Carrinhas', 'Motorizadas', 'Camiões', 'Autocarros'],
                'marcas' => [
                    'Toyota' => ['Hilux', 'Land Cruiser', 'Hiace'],
                    'Hyundai' => ['H100', 'Santa Fe', 'County'],
                    'Mitsubishi' => ['L200', 'Fuso Canter'],
                    'Nissan' => ['Navara', 'Urvan'],
                ],
                'descricoes' => [
                    'Viatura de apoio logístico e deslocação institucional.',
                    'Activo automóvel destinado a operações de campo.',
                    'Viatura utilizada para transporte e suporte operacional.',
                ],
            ],

            'Máquinas e Equipamentos Industriais' => [
                'profile_key' => 'industrial',
                'subcategorias' => ['Geradores', 'Compressores', 'Máquinas de Produção', 'Bombas', 'Transformadores'],
                'marcas' => [
                    'Caterpillar' => ['DE220E0', 'DP25N'],
                    'Atlas Copco' => ['GA22', 'XAS 88'],
                    'Cummins' => ['C110D5'],
                    'Siemens' => ['SITRANS P320'],
                ],
                'descricoes' => [
                    'Equipamento industrial essencial ao funcionamento operacional.',
                    'Máquina de produção ou apoio técnico da operação.',
                    'Activo industrial com impacto direto na capacidade operacional.',
                ],
            ],

            'Ferramentas' => [
                'profile_key' => 'ferramenta',
                'subcategorias' => ['Ferramentas Manuais', 'Furadeiras', 'Rebarbadoras',
                'Caixas de Ferramentas', 'Equipamentos de Medição'],

                'marcas' => [
                    'Bosch' => ['GBM 10 RE', 'GWS 9-125'],
                    'DeWalt' => ['DCD771C2', 'DWE4010'],
                    'Makita' => ['HP1630', 'GA5030'],
                    'Ingco' => ['HKTHP10871'],
                ],

                'descricoes' => [
                    'Ferramenta de apoio à manutenção e intervenção técnica.',
                    'Equipamento portátil de uso técnico e operacional.',
                    'Ferramenta destinada a oficinas e equipas de campo.',
                ],
            ],

            'Equipamentos de Segurança' => [
                'profile_key' => 'seguranca',
                'subcategorias' => ['Extintores', 'Câmaras CCTV', 'Alarmes', 'Detectores de Fumo', 'Equipamentos de Proteção'],
                'marcas' => [
                    'Hikvision' => ['DS-2CD2143G2-I', 'DS-7608NI-K2'],
                    'Dahua' => ['IPC-HDW1230T1', 'NVR4108HS'],
                    'Kidde' => ['FX340SC', 'EXA-6KG'],
                    '3M' => ['SecureFit 400', 'Protecta'],
                ],

                'descricoes' => [
                    'Equipamento dedicado à segurança patrimonial e ocupacional.',
                    'Activo de proteção física, vigilância ou prevenção.',
                    'Equipamento de segurança para mitigação de riscos.',
                ],

            ],

            'Equipamentos Médicos' => [
                'profile_key' => 'medico',
                'subcategorias' => ['Macas', 'Monitores Hospitalares',
                'Aparelhos de Diagnóstico', 'Cadeiras de Rodas', 'Bombas de Infusão'],

                'marcas' => [
                    'GE HealthCare' => ['CARESCAPE B450', 'LOGIQ P9'],
                    'Philips' => ['Efficia CM120', 'IntelliVue MX400'],
                    'Mindray' => ['BeneVision N12', 'DP-50'],
                    'Invacare' => ['Action 3NG'],
                ],
                'descricoes' => [
                    'Equipamento médico utilizado em apoio clínico e diagnóstico.',
                    'Activo médico destinado a monitorização e assistência.',
                    'Equipamento clínico para suporte operacional de saúde.',
                ],
            ],

            'Imóveis e Infraestruturas' => [
                'profile_key' => 'imovel',
                'subcategorias' => ['Edifícios', 'Escritórios', 'Armazéns', 'Lojas', 'Instalações Técnicas'],
                'marcas' => [
                    'Património Próprio' => ['Bloco Administrativo', 'Armazém Central'],
                    'InfraOne' => ['Loja Modular', 'Unidade Técnica'],
                    'SpaceBuild' => ['Escritório Executivo', 'Pavilhão Operacional'],
                ],
                
                'descricoes' => [
                    'Imóvel ou infraestrutura afeta ao funcionamento institucional.',
                    'Activo imobiliário utilizado para operações administrativas e logísticas.',
                    'Infraestrutura de suporte às atividades da organização.',
                ],
            ],

            'Equipamentos de Comunicação' => [
                'profile_key' => 'comunicacao',
                'subcategorias' => ['Rádios Comunicadores', 'Routers', 'Switches', 'Modems', 'Antenas'],
                'marcas' => [
                    'Motorola' => ['DP4400e', 'XT420'],
                    'Cisco' => ['ISR 1100', 'Catalyst 1000'],
                    'Ubiquiti' => ['UniFi U6 Pro', 'NanoStation M5'],
                    'Huawei' => ['B535', 'S5735-L24T4X'],
                ],
                'descricoes' => [
                    'Equipamento de comunicação e conectividade institucional.',
                    'Activo de rede e telecomunicações para suporte operacional.',
                    'Equipamento de comunicação para integração tecnológica.',
                ],
            ],

            'Equipamentos de Energia' => [
                'profile_key' => 'energia',
                'subcategorias' => ['Painéis Solares', 'Inversores', 'Baterias', 'Geradores', 'Estabilizadores'],
                'marcas' => [
                    'Huawei' => ['SUN2000-10KTL', 'LUNA2000'],
                    'SMA' => ['Sunny Boy 5.0'],
                    'Victron' => ['MultiPlus-II 48/5000'],
                    'APC' => ['Easy UPS SRV'],
                ],
                'descricoes' => [
                    'Equipamento de geração, conversão ou reserva de energia.',
                    'Activo energético para continuidade operacional.',
                    'Sistema de energia de apoio à infraestrutura crítica.',
                ],
            ],

            'Ativos Operacionais' => [
                'profile_key' => 'operacional',
                'subcategorias' => ['Equipamentos de Campo', 'Máquinas de Apoio', 'Equipamentos de Produção', 'Equipamentos de Logística', 'Empilhadores'],
                'marcas' => [
                    'Toyota Material Handling' => ['8FG25', 'BT Staxio'],
                    'JCB' => ['3CX', 'TLT35D'],
                    'John Deere' => ['310L EP'],
                    'Caterpillar' => ['TH255C'],
                ],
                'descricoes' => [
                    'Activo operacional utilizado diretamente na atividade-fim.',
                    'Equipamento de campo ou apoio à execução operacional.',
                    'Activo produtivo com utilização intensiva na operação.',
                ],
            ],



            'Materiais e Utensílios' => [
                'profile_key' => 'material',
                'subcategorias' => ['Contentores', 'Prateleiras', 'Caixas Organizadoras', 'Carrinhos de Transporte', 'Utensílios Operacionais'],
                'marcas' => [
                    'Stanley' => ['Essential Toolbox', 'FatMax Cart'],
                    'Rubbermaid' => ['BRUTE 121L', 'Utility Cart'],
                    'Tramontina' => ['Carrinho Multiuso', 'Estante Modular'],
                    'Metalone' => ['Shelf Pro 180'],
                ],
                'descricoes' => [
                    'Material de apoio à organização, armazenamento e transporte interno.',
                    'Utensílio operacional utilizado em suporte logístico.',
                    'Item funcional para acondicionamento e manuseio interno.',
                ],
            ],

            'Outros Ativos' => [
                'profile_key' => 'outros',
                'subcategorias' => ['Bens Diversos', 'Itens Não Classificados', 'Equipamentos Especiais', 'Ativos Temporários'],
                'marcas' => [
                    'Genérico' => ['Modelo Standard'],
                    'Especialidade' => ['Configuração Técnica'],
                    'Custom' => ['Item Personalizado'],
                ],

                'descricoes' => [
                    'Activo classificado em grupo residual ou especial.',
                    'Bem diverso ainda sem enquadramento específico.',
                    'Activo especial de uso institucional.',
                ],
            ],

        ];
    }

    public static function categoryNames(): array {
        return array_keys(self::categories());
    }

    public static function forCategory(Categoria|string|null $categoria): ?array {
        $name = $categoria instanceof Categoria ? $categoria->name : $categoria;

        if (!$name) {
            return null;
        }

        foreach (self::categories() as $categoryName => $definition) {
            if (strcasecmp($categoryName, (string) $name) === 0) {
                return $definition + ['name' => $categoryName];
            }
        }

        return null;
    }

    public static function profileKey(Categoria|string|null $categoria): ?string {
        return self::forCategory($categoria)['profile_key'] ?? null;
    }

    public static function subcategorias(Categoria|string|null $categoria): array {
        return self::forCategory($categoria)['subcategorias'] ?? [];
    }

    public static function marcas(Categoria|string|null $categoria): array {
        return self::forCategory($categoria)['marcas'] ?? [];
    }


    public static function modelos(Categoria|string|null $categoria, ?string $marca = null): array {

        $marcas = self::marcas($categoria);

        if ($marca === null) {
            return Arr::flatten(array_values($marcas));
        }

        foreach ($marcas as $marcaNome => $modelos) {
            if (strcasecmp($marcaNome, $marca) === 0) {
                return $modelos;
            }
        }

        return [];
    }

    public static function descricoes(Categoria|string|null $categoria): array
    {
        return self::forCategory($categoria)['descricoes'] ?? ['Activo institucional'];
    }
}
