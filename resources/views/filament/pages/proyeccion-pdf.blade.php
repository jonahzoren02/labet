<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyección de Ventas {{ $anio }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Lato', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #395155;
            background: #FFFFFF;
            margin: 0;
            padding: 12px;
            font-size: 10px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-bottom: 2px solid #03A450;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #03A450;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 10px;
            color: #395155;
        }
        .meta {
            text-align: right;
            font-size: 9px;
            color: #395155;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 4px 3px;
            text-align: right;
            vertical-align: middle;
            word-wrap: break-word;
        }
        th {
            background: #03A450;
            color: #FFFFFF;
            font-size: 9px;
            text-align: center;
            font-weight: 700;
        }
        th.col-vendedor, td.col-vendedor {
            text-align: left;
            width: 13%;
        }
        td.col-total, th.col-total {
            background: #F5F7F7;
            font-weight: 700;
            width: 8%;
        }
        th.col-total {
            background: #03A450;
        }
        tbody tr:nth-child(even) {
            background: #F5F7F7;
        }
        tfoot td {
            background: #e8f5ee;
            font-weight: 700;
            border-top: 2px solid #03A450;
        }
        .cant {
            display: block;
            font-weight: 700;
            color: #395155;
        }
        .monto {
            display: block;
            font-size: 8.5px;
            color: #03A450;
        }
        .linea {
            display: block;
            font-size: 8px;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Reporte de Proyección de Ventas — Año {{ $anio }}</h1>
            <p>
                Alcance:
                <strong>
                    @if($esGlobal)
                        {{ !empty($lineaFiltro) ? "Línea: {$lineaFiltro}" : 'Todos los vendedores (Global)' }}
                        @if(!empty($seleccionParcial))
                            · Selección ({{ count($filas) }} vendedores)
                        @endif
                    @else
                        {{ $vendedorNombre ?? 'Vendedor' }}
                    @endif
                </strong>
            </p>
        </div>
        <div class="meta">
            <div>Tipo de cambio: <strong>{{ number_format($tipoCambio, 2) }}</strong></div>
            <div>Generado: {{ now()->format('d/m/Y H:i') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-vendedor">Vendedor</th>
                @foreach($meses as $nombreMes)
                    <th>{{ mb_substr($nombreMes, 0, 3) }}</th>
                @endforeach
                <th class="col-total">Total {{ $anio }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($filas as $fila)
                <tr>
                    <td class="col-vendedor">
                        <strong>{{ $fila['vendedor'] }}</strong>
                        @if($fila['linea'] !== '')
                            <span class="linea">{{ $fila['linea'] }}</span>
                        @endif
                    </td>
                    @foreach($meses as $numMes => $nombreMes)
                        <td>
                            <span class="cant">{{ number_format($fila['meses'][$numMes]['cantidad'], 2) }}</span>
                            <span class="monto">S/ {{ number_format($fila['meses'][$numMes]['monto_pen'], 2) }}</span>
                            <span class="monto">US$ {{ number_format($fila['meses'][$numMes]['monto_usd'], 2) }}</span>
                            <span class="linea">Conv: S/ {{ number_format($fila['meses'][$numMes]['monto_usd_en_pen'], 2) }}</span>
                            <span class="cant">Tot: S/ {{ number_format($fila['meses'][$numMes]['monto_total_pen'], 2) }}</span>
                        </td>
                    @endforeach
                    <td class="col-total">
                        <span class="cant">{{ number_format($fila['total_cantidad'], 2) }}</span>
                        <span class="monto">S/ {{ number_format($fila['total_monto_pen'], 2) }}</span>
                        <span class="monto">US$ {{ number_format($fila['total_monto_usd'], 2) }}</span>
                        <span class="linea">Conv: S/ {{ number_format($fila['total_usd_en_pen'], 2) }}</span>
                        <span class="cant">Tot: S/ {{ number_format($fila['total_monto_total_pen'], 2) }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
        @if($esGlobal && count($filas) > 1)
            <tfoot>
                <tr>
                    <td class="col-vendedor">TOTAL GENERAL</td>
                    @foreach($meses as $numMes => $nombreMes)
                        <td>
                            <span class="cant">{{ number_format($totales['meses'][$numMes]['cantidad'], 2) }}</span>
                            <span class="monto">S/ {{ number_format($totales['meses'][$numMes]['monto_pen'], 2) }}</span>
                            <span class="monto">US$ {{ number_format($totales['meses'][$numMes]['monto_usd'], 2) }}</span>
                            <span class="linea">Conv: S/ {{ number_format($totales['meses'][$numMes]['monto_usd_en_pen'], 2) }}</span>
                            <span class="cant">Tot: S/ {{ number_format($totales['meses'][$numMes]['monto_total_pen'], 2) }}</span>
                        </td>
                    @endforeach
                    <td class="col-total">
                        <span class="cant">{{ number_format($totales['total_cantidad'], 2) }}</span>
                        <span class="monto">S/ {{ number_format($totales['total_monto_pen'], 2) }}</span>
                        <span class="monto">US$ {{ number_format($totales['total_monto_usd'], 2) }}</span>
                        <span class="linea">Conv: S/ {{ number_format($totales['total_usd_en_pen'], 2) }}</span>
                        <span class="cant">Tot: S/ {{ number_format($totales['total_monto_total_pen'], 2) }}</span>
                    </td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>
