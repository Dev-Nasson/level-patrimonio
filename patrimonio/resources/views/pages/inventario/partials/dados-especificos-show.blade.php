@php
    $linhasDadosEspecificos = \App\Support\AtivoProfile::displayRows($ativo->categoria, $ativo->dados_especificos ?? []);
@endphp

@if (count($linhasDadosEspecificos))
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">Dados específicos do activo</h6>
        </div>

        <div class="card-body">
            @foreach ($linhasDadosEspecificos as $linha)
                <div class="kv-line">
                    <div class="kv-label">{{ $linha['label'] }}</div><span class="kv-dot">•</span>
                    <div class="kv-value">{{ $linha['value'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endif
