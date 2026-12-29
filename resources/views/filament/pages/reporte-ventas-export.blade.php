<!DOCTYPE html>
<html lang="es" @if($esExcel) xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40" @endif>
<head>
    <meta charset="UTF-8">
    <title>Reporte Analítico de Ventas</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Lato', Arial, sans-serif;
            color: #395155;
            background: #FFFFFF;
            margin: 0;
            padding: 12px;
            font-size: 10px;
        }
        .header {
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
            margin: 4px 0 0;
            font-size: 9.5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 5px 6px;
            vertical-align: middle;
        }
        th {
            background: #03A450;
            color: #FFFFFF;
            font-size: 9px;
            text-align: left;
            font-weight: 700;
        }
        .num {
            text-align: right;
            white-space: nowrap;
        }
        .center {
            text-align: center;
        }
        tbody tr:nth-child(even) {
            background: #F5F7F7;
        }
        tfoot td {
            background: #e8f5ee;
            font-weight: 700;
            border-top: 2px solid #03A450;
        }
        .sub {
            display: block;
            font-size: 8px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte Analítico de Ventas — Agrupado por {{ $tituloAgrupacion }}</h1>
        <p>
            Filtros: <strong>{{ $descripcionFiltros }}</strong> |
            Tipo de Cambio: <strong>{{ number_format($tipoCambio, 2) }}</strong> |
            Generado: {{ now()->format('d/m/Y H:i') }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="center">#</th>
                <th>{{ $tituloAgrupacion }}</th>
                <th>Fechas de Venta</th>
                @if(!empty($mostrarProductosDetalle))
                    <th>Principales Productos (Cant. / Frecuencia / Fechas)</th>
                @endif
                <th class="num">Comprobantes</th>
                <th class="num">Cantidad</th>
                <th class="num">PEN (S/)</th>
                <th class="num">USD (US$)</th>
                <th class="num">USD → PEN</th>
                <th class="num">Total Consolidado (S/)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($filas as $idx => $fila)
                @php
                    $fechasVenta = $fila['fechas_venta'] ?? [];
                @endphp
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $fila['etiqueta'] }}</strong>
                        @if($fila['subetiqueta'] !== '')
                            <span class="sub">{{ $fila['subetiqueta'] }}</span>
                        @endif
                    </td>
                    <td>{{ count($fechasVenta) > 0 ? implode(', ', $fechasVenta) : 'Sin fecha' }}</td>
                    @if(!empty($mostrarProductosDetalle))
                        <td>
                            @foreach(array_slice($fila['productos_detalle'] ?? [], 0, 5) as $prod)
                                @php
                                    $fechasProd = $prod['fechas_venta'] ?? [];
                                @endphp
                                <div>
                                    • {{ $prod['producto'] }}:
                                    <strong>{{ number_format($prod['cantidad'], 2) }}</strong> {{ $prod['umd'] }}
                                    ({{ $prod['veces'] }}x · S/ {{ number_format($prod['monto_total_pen'], 2) }})
                                    @if(count($fechasProd) > 0)
                                        [{{ implode(', ', $fechasProd) }}]
                                    @endif
                                </div>
                            @endforeach
                        </td>
                    @endif
                    <td class="num">{{ number_format($fila['ventas_count']) }}</td>
                    <td class="num">{{ number_format($fila['cantidad'], 2) }}</td>
                    <td class="num">S/ {{ number_format($fila['monto_pen'], 2) }}</td>
                    <td class="num">US$ {{ number_format($fila['monto_usd'], 2) }}</td>
                    <td class="num">S/ {{ number_format($fila['monto_usd_en_pen'], 2) }}</td>
                    <td class="num"><strong>S/ {{ number_format($fila['monto_total_pen'], 2) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="{{ !empty($mostrarProductosDetalle) ? 4 : 3 }}" class="num">TOTAL GENERAL (FILTROS APLICADOS):</td>
                <td class="num">{{ number_format($resumen['total_ventas']) }}</td>
                <td class="num">{{ number_format($resumen['total_cantidad'], 2) }}</td>
                <td class="num">S/ {{ number_format($resumen['total_pen'], 2) }}</td>
                <td class="num">US$ {{ number_format($resumen['total_usd'], 2) }}</td>
                <td class="num">S/ {{ number_format($resumen['total_usd_en_pen'], 2) }}</td>
                <td class="num">S/ {{ number_format($resumen['total_general_pen'], 2) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
