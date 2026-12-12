<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>

    <style>

        @page {
            margin: 22px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 11px;
        }

        .header {
            border-bottom: 2px solid #1e3a5f;
            padding-bottom: 12px;
            margin-bottom: 14px;
        }

        .title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 11px;
            color: #475569;
        }

        .meta {
            margin-top: 8px;
            font-size: 10px;
            color: #64748b;
        }

        .summary {
            width: 100%;
            margin: 14px 0 12px;
        }

        .summary td {
            width: 33.33%;
            padding: 8px;
        }

        .summary-box {
            border: 1px solid #dbe4ef;
            border-radius: 10px;
            padding: 10px;
        }

        .summary-label {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .summary-value {
            font-size: 16px;
            font-weight: 700;
        }

        .chips {
            margin: 8px 0 14px;
        }

        .chip {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            padding: 4px 8px;
            margin: 0 6px 6px 0;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #f1f5f9;
            color: #334155;
            font-size: 10px;
            text-transform: uppercase;
            padding: 8px;
            border: 1px solid #dbe4ef;
            text-align: left;
        }

        tbody td {
            padding: 7px 8px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }

        td.assets-cell {
            line-height: 1.35;
        }

        td.assets-cell .asset-item {
            display: block;
            margin-bottom: 8px;
        }

        td.assets-cell .asset-item:last-child {
            margin-bottom: 0;
        }

        tbody tr:nth-child(even) {
            background: #fcfdff;
        }

        .footer {
            margin-top: 12px;
            font-size: 9px;
            color: #64748b;
            text-align: right;
        }
    </style>

</head>

<body>

    <div class="header">

        {{-- Aqui aparecerá a logo da Empresa --}}
        <img src="" alt="Logo da empresa ">
        <div class="title">{{ $titulo }}</div>
        <div class="subtitle">{{ $subtitulo }}</div>
        <div class="meta">Gerado em {{ $generated_at->format('d/m/Y H:i') }} • {{ $count }} registo(s)</div>

    </div>

    <table class="summary" cellspacing="0" cellpadding="0">

        <tr>
            @foreach ($summary as $item)
                <td>
                    <div class="summary-box">
                        <div class="summary-label">{{ $item['label'] }}</div>
                        <div class="summary-value">{{ $item['value'] }}</div>
                    </div>
                </td>
            @endforeach
        </tr>

    </table>

    @if (!empty($active_filters))
        <div class="chips">
            @foreach ($active_filters as $filter)
                <span class="chip">{{ $filter['label'] }}: {{ $filter['value'] }}</span>
            @endforeach
        </div>
    @endif

    <table>
        <thead>
            <tr>
                @foreach ($columns as $column)
                    <th>{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $cell)
                        @php
                            $isCompraAssetsCell = $tipo === 'compras' && $loop->index === 3;
                        @endphp
                        <td class="{{ $isCompraAssetsCell ? 'assets-cell' : '' }}">
                            @if ($isCompraAssetsCell)
                                @php
                                    $assetLines = preg_split('/\r\n|\r|\n/', (string) $cell) ?: [];
                                    $assetLines = array_values(array_filter(array_map('trim', $assetLines), fn ($line) => $line !== ''));
                                @endphp
                                @if (empty($assetLines))
                                    —
                                @else
                                    @foreach ($assetLines as $assetLine)
                                        <span class="asset-item">{{ $assetLine }}</span>
                                    @endforeach
                                @endif
                            @else
                                {{ $cell }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}">Nenhum registo encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Relatório emitido pela Level-Soft.</div>
</body>

</html>
