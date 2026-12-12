# Correções dos gráficos do Dashboard

Este documento resume as correções aplicadas ao projeto `level-patrimonio-v2 - 13-04-2026`.

## 1. Custos de Manutenção

### Problema encontrado
O Dashboard calculava o gráfico a partir da tabela/model `Historico`, enquanto o restante sistema considera como histórico de manutenção os registos de `Programa` com `status = 'Concluida'`.

Isso fazia o valor do gráfico divergir dos custos que o utilizador visualiza no módulo de Histórico e nos detalhes do ativo.

Também existia duplicação do mês atual porque o código gerava o mês atual com `range(5, 0)` e depois o adicionava novamente com `push(now()->startOfMonth())`.

### Correção
O gráfico agora usa:

- tabela/model: `Programa`;
- filtro: `status = 'Concluida'`;
- campo de data: `data_conclusao`;
- cálculo: `SUM(custo)` por `YYYY-MM`;
- período: 6 meses anteriores + mês atual, sem duplicação.

## 2. Variação percentual dos custos

### Problema encontrado
Quando o mês anterior era zero e o mês atual tinha custos, o sistema mostrava artificialmente `+100%`.

### Correção
A variação percentual só é calculada quando o mês anterior possui uma base maior que zero. Caso contrário, o Dashboard informa que não existe base percentual de comparação.

## 3. Rentabilização

### Problema encontrado
A consulta do Dashboard agregava todos os registos de `rentabilizacaos`, incluindo estados que o próprio módulo classifica como não rentáveis, por exemplo:

- `Block`;
- `Em análise`;
- `Inativo`.

Além disso, `Melhor categoria` e `Maior margem` eram calculados apenas sobre as 5 categorias escolhidas para o gráfico, podendo ignorar uma categoria com maior margem que estivesse fora desse Top 5 por receita.

### Correção
O Dashboard agora usa exatamente os estados aceites pelo model `Rentabilizacao::rentavelRawStatuses()`:

- `Rentável`;
- `Rentavel`;
- `Active`;
- `Activo`;
- `Concluído`;
- `Concluido`.

Regras aplicadas:

- Receita e custo são somados por categoria somente para registos rentáveis.
- O gráfico mostra as 5 categorias com maior receita.
- `Melhor categoria` e `Maior margem` são calculados sobre todas as categorias rentáveis, não apenas sobre as 5 exibidas.
- O ROI do Dashboard é consolidado sobre todas as rentabilizações rentáveis:

`ROI = ((Receita Total - Custo Total) / Custo Total) × 100`

Quando o custo total é zero, o ROI apresentado é zero, seguindo a mesma regra defensiva usada no model.

## 4. Ativos por Categoria

### Problema encontrado
O gráfico mostrava apenas as 5 maiores categorias, mas os percentuais da legenda eram calculados sobre o total de todos os ativos. Como o ApexCharts recalcula os percentuais somente com as séries exibidas, os percentuais visuais podiam divergir.

### Correção
O Dashboard agora mostra:

- Top 5 categorias;
- `Outras categorias`, contendo a soma das restantes.

Assim, a soma das séries volta a representar 100% dos ativos.

## Ficheiros alterados

- `app/Http/Controllers/DashboardController.php`
- `resources/views/dashboard/index.blade.php`

O ficheiro `patrimonio.sql` original foi preservado sem alterações.
