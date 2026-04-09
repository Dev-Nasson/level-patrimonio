<?php
    $dadosEspecificosPayload = old('dados_especificos', $dadosEspecificos ?? []);
    $marcasPayload = $marcas
        ->map(fn($marca) => [
            'id' => $marca->id,
            'name' => $marca->name,
            'categoria_id' => $marca->categoria_id,
        ])
        ->values();
?>

<div class="card mb-4 shadow-sm d-none" id="cardDadosEspecificos">
    <div class="card-header fw-bold" id="cardDadosEspecificosTitulo">Dados adicionais do ativo</div>

    <div class="card-body">
        <div class="alert alert-info py-2 px-3 mb-3 d-none" id="dadosEspecificosResumo"></div>
        <div class="row g-3" id="dadosEspecificosFields"></div>
    </div>
</div>

<script type="application/json" id="ativo-form-config"><?php echo json_encode([
    'perfis' => \App\Support\AtivoProfile::frontendProfiles(),
    'marcas' => $marcasPayload,
    'dadosEspecificos' => $dadosEspecificosPayload,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
<?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/inventario/partials/dados-especificos.blade.php ENDPATH**/ ?>