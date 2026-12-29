<!DOCTYPE html>
<html lang="es" @if($esExcel) xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40" @endif>
<head>
    <meta charset="UTF-8">
    <title>Reporte Detallado de Proyecciones {{ $anio }}</title>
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
            margin-bottom: 14px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #03A450;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 10px;
        }
        .linea-titulo {
            background: #03A450;
            color: #FFFFFF;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 700;
            margin: 14px 0 8px;
        }
        .vendedor-bloque {
            border: 1px solid #d1d5db;
            padding: 8px;
            margin-bottom: 14px;
            page-break-inside: avoid;
        }
        .vendedor-titulo {
            font-size: 11.5px;
            font-weight: 700;
            color: #395155;
            border-bottom: 1px solid #03A450;
            padding-bottom: 4px;
            margin-bottom: 8px;
        }
        .mes-titulo {
            font-size: 10px;
            font-weight: 700;
            color: #03A450;
            margin: 8px 0 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 4px 6px;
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
        .resumen-titulo {
            font-size: 10.5px;
            font-weight: 700;
            color: #395155;
            margin: 10px 0 4px;
        }
        .sin-datos {
            font-style: italic;
            color: #6b7280;
            padding: 6px 0;
        }
        .global-box {
            margin-top: 14px;
            border: 2px solid #03A450;
            background: #e8f5ee;
            padding: 8px 10px;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte Detallado de Proyecciones — Año {{ $anio }}</h1>
        <p>
            Línea: <strong>{{ $lineaFiltro ?? 'Todas las líneas' }}</strong> |
            @if(!empty($seleccionParcial))
                Alcance: <strong>Vendedores seleccionados</strong> |
            @endif
            Tipo de Cambio (USD → PEN): <strong>{{ number_format($tipoCambio, 2) }}</strong> |
            Generado: {{ now()->format('d/m/Y H:i') }}
        </p>
    </div>

    @foreach($lineas as $bloqueLinea)
        <div class="linea-titulo">
            LÍNEA DE VENTAS: {{ $bloqueLinea['linea'] }}
        </div>

        @foreach($bloqueLinea['vendedores'] as $vendedor)
            <div class="vendedor-bloque">
                <div class="vendedor-titulo">
                    Vendedor: {{ $vendedor['nombre'] }} ({{ $vendedor['linea'] }})
                </div>

                @if(empty($vendedor['meses_detalle']))
                    <div class="sin-datos">Sin productos proyectados en {{ $anio }}.</div>
                @else
                    @foreach($vendedor['meses_detalle'] as $mesInfo)
                        <div class="mes-titulo">Mes: {{ $mesInfo['nombre'] }} {{ $anio }}</div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Producto</th>
                                    <th class="center">Unidad</th>
                                    <th class="num">Cantidad</th>
                                    <th class="num">Precio</th>
                                    <th class="center">Divisa</th>
                                    <th class="num">Total</th>
                                    <th class="num">Total en S/ (TC {{ number_format($tipoCambio, 2) }})</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mesInfo['filas'] as $fila)
                                    <tr>
                                        <td>{{ $fila['cliente'] }}</td>
                                        <td>{{ $fila['producto'] }}</td>
                                        <td class="center">{{ $fila['unidad'] }}</td>
                                        <td class="num">{{ number_format($fila['cantidad'], 2) }}</td>
                                        <td class="num">{{ number_format($fila['precio'], 2) }}</td>
                                        <td class="center">{{ $fila['divisa'] }}</td>
                                        <td class="num">{{ $fila['divisa'] === 'USD' ? 'US$' : 'S/' }} {{ number_format($fila['total_origen'], 2) }}</td>
                                        <td class="num">S/ {{ number_format($fila['total_soles'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="num">TOTAL {{ mb_strtoupper($mesInfo['nombre']) }}:</td>
                                    <td class="num">{{ number_format($mesInfo['totales']['cantidad'], 2) }}</td>
                                    <td colspan="2" class="num">
                                        PEN: S/ {{ number_format($mesInfo['totales']['monto_pen'], 2) }} |
                                        USD: US$ {{ number_format($mesInfo['totales']['monto_usd'], 2) }}
                                    </td>
                                    <td class="num">Conv.: S/ {{ number_format($mesInfo['totales']['monto_usd_en_pen'], 2) }}</td>
                                    <td class="num">S/ {{ number_format($mesInfo['totales']['monto_total_pen'], 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    @endforeach
                @endif

                <div class="resumen-titulo">Resumen Mensual y Anual — {{ $vendedor['nombre'] }} ({{ $anio }})</div>
                <table>
                    <thead>
                        <tr>
                            <th>Mes</th>
                            <th class="num">Cantidad Proyectada</th>
                            <th class="num">Total PEN (S/)</th>
                            <th class="num">Total USD (US$)</th>
                            <th class="num">USD → PEN (TC {{ number_format($tipoCambio, 2) }})</th>
                            <th class="num">Total General (S/)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vendedor['resumen_mensual'] as $resMes)
                            <tr>
                                <td>{{ $resMes['nombre'] }}</td>
                                <td class="num">{{ number_format($resMes['cantidad'], 2) }}</td>
                                <td class="num">S/ {{ number_format($resMes['monto_pen'], 2) }}</td>
                                <td class="num">US$ {{ number_format($resMes['monto_usd'], 2) }}</td>
                                <td class="num">S/ {{ number_format($resMes['monto_usd_en_pen'], 2) }}</td>
                                <td class="num"><strong>S/ {{ number_format($resMes['monto_total_pen'], 2) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>TOTAL ANUAL {{ $anio }}</td>
                            <td class="num">{{ number_format($vendedor['total_anual']['cantidad'], 2) }}</td>
                            <td class="num">S/ {{ number_format($vendedor['total_anual']['monto_pen'], 2) }}</td>
                            <td class="num">US$ {{ number_format($vendedor['total_anual']['monto_usd'], 2) }}</td>
                            <td class="num">S/ {{ number_format($vendedor['total_anual']['monto_usd_en_pen'], 2) }}</td>
                            <td class="num">S/ {{ number_format($vendedor['total_anual']['monto_total_pen'], 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endforeach

        <table>
            <tfoot>
                <tr>
                    <td>SUBTOTAL LÍNEA {{ mb_strtoupper($bloqueLinea['linea']) }}</td>
                    <td class="num">Cantidad: {{ number_format($bloqueLinea['totales']['cantidad'], 2) }}</td>
                    <td class="num">PEN: S/ {{ number_format($bloqueLinea['totales']['monto_pen'], 2) }}</td>
                    <td class="num">USD: US$ {{ number_format($bloqueLinea['totales']['monto_usd'], 2) }}</td>
                    <td class="num">USD→PEN: S/ {{ number_format($bloqueLinea['totales']['monto_usd_en_pen'], 2) }}</td>
                    <td class="num">Total S/: S/ {{ number_format($bloqueLinea['totales']['monto_total_pen'], 2) }}</td>
                </tr>
            </tfoot>
        </table>
    @endforeach

    <div class="global-box">
        TOTAL GENERAL ({{ $lineaFiltro ?? 'Todas las líneas' }} — {{ $anio }}):
        Cantidad: {{ number_format($totalesGlobales['cantidad'], 2) }} |
        PEN: S/ {{ number_format($totalesGlobales['monto_pen'], 2) }} |
        USD: US$ {{ number_format($totalesGlobales['monto_usd'], 2) }} |
        USD→PEN: S/ {{ number_format($totalesGlobales['monto_usd_en_pen'], 2) }} |
        Total General S/: S/ {{ number_format($totalesGlobales['monto_total_pen'], 2) }}
    </div>
</body>
</html>
