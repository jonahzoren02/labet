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
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            margin: 16px 0 10px;
        }
        .vendedor-bloque {
            border: 1px solid #d1d5db;
            border-left: 5px solid #03A450;
            padding: 10px 12px;
            margin-bottom: 18px;
            background: #FFFFFF;
        }
        .vendedor-banner {
            background: #e8f5ee;
            border-bottom: 2px solid #03A450;
            padding: 7px 10px;
            margin: -10px -12px 10px;
            font-size: 12px;
            font-weight: 700;
            color: #395155;
        }
        .seccion-titulo {
            font-size: 10.5px;
            font-weight: 700;
            color: #395155;
            background: #F5F7F7;
            border-left: 3px solid #03A450;
            padding: 4px 8px;
            margin: 12px 0 6px;
        }
        .mes-titulo {
            font-size: 10px;
            font-weight: 700;
            color: #395155;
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
        table.tabla-detalle th {
            background: #395155;
            color: #FFFFFF;
            font-size: 9px;
            text-align: left;
            font-weight: 700;
        }
        table.tabla-resumen th {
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
        .sin-datos {
            font-style: italic;
            color: #6b7280;
            padding: 6px 0;
        }
        .global-bloque {
            border: 1px solid #03A450;
            border-left: 5px solid #03A450;
            padding: 10px 12px;
            margin-top: 16px;
            background: #FFFFFF;
        }
        .global-box {
            margin-top: 12px;
            border: 2px solid #03A450;
            background: #e8f5ee;
            padding: 8px 10px;
            font-weight: 700;
        }
        .salto-pagina {
            page-break-before: always;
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
                <div class="vendedor-banner">
                    VENDEDOR: {{ $vendedor['nombre'] }} — Línea: {{ $vendedor['linea'] }}
                </div>

                <div class="seccion-titulo">1. Detalle Mensual por Producto — {{ $vendedor['nombre'] }}</div>
                @if(empty($vendedor['meses_detalle']))
                    <div class="sin-datos">Sin productos proyectados en {{ $anio }}.</div>
                @else
                    @foreach($vendedor['meses_detalle'] as $mesInfo)
                        <div class="mes-titulo">Mes: {{ $mesInfo['nombre'] }} {{ $anio }}</div>
                        <table class="tabla-detalle">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th class="center">Unidad</th>
                                    <th class="num">Cantidad</th>
                                    <th class="num">Precio Prom. (S/)</th>
                                    <th class="num">Precio Prom. (US$)</th>
                                    <th class="center">Divisa</th>
                                    <th class="num">Total (S/)</th>
                                    <th class="num">Total (US$)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mesInfo['filas'] as $fila)
                                    <tr>
                                        <td>{{ $fila['producto'] }}</td>
                                        <td class="center">{{ $fila['unidad'] }}</td>
                                        <td class="num">{{ number_format($fila['cantidad'], 2) }}</td>
                                        <td class="num">S/ {{ number_format($fila['precio_pen'], 2) }}</td>
                                        <td class="num">US$ {{ number_format($fila['precio_usd'], 2) }}</td>
                                        <td class="center">{{ $fila['divisa'] }}</td>
                                        <td class="num"><strong>S/ {{ number_format($fila['total_soles'], 2) }}</strong></td>
                                        <td class="num"><strong>US$ {{ number_format($fila['total_dolares'], 2) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="num">TOTAL {{ mb_strtoupper($mesInfo['nombre']) }}:</td>
                                    <td class="num">{{ number_format($mesInfo['totales']['cantidad'], 2) }}</td>
                                    <td colspan="3" class="num">
                                        PEN: S/ {{ number_format($mesInfo['totales']['monto_pen'], 2) }} |
                                        USD: US$ {{ number_format($mesInfo['totales']['monto_usd'], 2) }} |
                                        Conv.: S/ {{ number_format($mesInfo['totales']['monto_usd_en_pen'], 2) }}
                                    </td>
                                    <td class="num">S/ {{ number_format($mesInfo['totales']['monto_total_pen'], 2) }}</td>
                                    <td class="num">US$ {{ number_format($mesInfo['totales']['monto_total_pen'] / $tipoCambio, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    @endforeach
                @endif

                <div class="seccion-titulo">2. Resumen Mensual y Anual — {{ $vendedor['nombre'] }} ({{ $anio }})</div>
                <table class="tabla-resumen">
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

                <div class="seccion-titulo">3. Consolidado Anual de Productos — {{ $vendedor['nombre'] }} ({{ $anio }})</div>
                @if(empty($vendedor['resumen_productos_anual']))
                    <div class="sin-datos">Sin productos consolidados en {{ $anio }}.</div>
                @else
                    <table class="tabla-resumen">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="center">Unidad</th>
                                <th class="num">Cantidad Anual</th>
                                <th class="num">Precio Prom. (S/)</th>
                                <th class="num">Precio Prom. (US$)</th>
                                <th class="center">Divisa</th>
                                <th class="num">Total Anual (S/)</th>
                                <th class="num">Total Anual (US$)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vendedor['resumen_productos_anual'] as $prodAnual)
                                <tr>
                                    <td>{{ $prodAnual['producto'] }}</td>
                                    <td class="center">{{ $prodAnual['unidad'] }}</td>
                                    <td class="num">{{ number_format($prodAnual['cantidad'], 2) }}</td>
                                    <td class="num">S/ {{ number_format($prodAnual['precio_pen'], 2) }}</td>
                                    <td class="num">US$ {{ number_format($prodAnual['precio_usd'], 2) }}</td>
                                    <td class="center">{{ $prodAnual['divisa'] }}</td>
                                    <td class="num"><strong>S/ {{ number_format($prodAnual['total_soles'], 2) }}</strong></td>
                                    <td class="num"><strong>US$ {{ number_format($prodAnual['total_dolares'], 2) }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" class="num">TOTAL PRODUCTOS {{ mb_strtoupper($vendedor['nombre']) }}:</td>
                                <td class="num">{{ number_format($vendedor['total_anual']['cantidad'], 2) }}</td>
                                <td colspan="3" class="num">
                                    PEN: S/ {{ number_format($vendedor['total_anual']['monto_pen'], 2) }} |
                                    USD: US$ {{ number_format($vendedor['total_anual']['monto_usd'], 2) }}
                                </td>
                                <td class="num">S/ {{ number_format($vendedor['total_anual']['monto_total_pen'], 2) }}</td>
                                <td class="num">US$ {{ number_format($vendedor['total_anual']['monto_total_pen'] / $tipoCambio, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                @endif
            </div>
        @endforeach

        <table class="tabla-resumen">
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

    <div class="global-bloque {{ !$esExcel ? 'salto-pagina' : '' }}">
        <div class="vendedor-banner">
            RESUMEN GLOBAL MENSUAL DE PRODUCTOS — TODOS LOS VENDEDORES FILTRADOS ({{ $anio }})
        </div>
        @if(empty($resumenGlobalMensualProductos))
            <div class="sin-datos">Sin proyecciones registradas para el período seleccionado.</div>
        @else
            @foreach($resumenGlobalMensualProductos as $mesGlobal)
                <div class="mes-titulo">Mes: {{ $mesGlobal['nombre'] }} {{ $anio }}</div>
                <table class="tabla-resumen">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="center">Unidad</th>
                            <th class="num">Cantidad Total Mes</th>
                            <th class="num">Precio Prom. (S/)</th>
                            <th class="num">Precio Prom. (US$)</th>
                            <th class="center">Divisa</th>
                            <th class="num">Total Mes (S/)</th>
                            <th class="num">Total Mes (US$)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mesGlobal['filas'] as $fila)
                            <tr>
                                <td>{{ $fila['producto'] }}</td>
                                <td class="center">{{ $fila['unidad'] }}</td>
                                <td class="num">{{ number_format($fila['cantidad'], 2) }}</td>
                                <td class="num">S/ {{ number_format($fila['precio_pen'], 2) }}</td>
                                <td class="num">US$ {{ number_format($fila['precio_usd'], 2) }}</td>
                                <td class="center">{{ $fila['divisa'] }}</td>
                                <td class="num"><strong>S/ {{ number_format($fila['total_soles'], 2) }}</strong></td>
                                <td class="num"><strong>US$ {{ number_format($fila['total_dolares'], 2) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" class="num">TOTAL GLOBAL {{ mb_strtoupper($mesGlobal['nombre']) }}:</td>
                            <td class="num">{{ number_format($mesGlobal['totales']['cantidad'], 2) }}</td>
                            <td colspan="3" class="num">
                                PEN: S/ {{ number_format($mesGlobal['totales']['monto_pen'], 2) }} |
                                USD: US$ {{ number_format($mesGlobal['totales']['monto_usd'], 2) }} |
                                Conv.: S/ {{ number_format($mesGlobal['totales']['monto_usd_en_pen'], 2) }}
                            </td>
                            <td class="num">S/ {{ number_format($mesGlobal['totales']['monto_total_pen'], 2) }}</td>
                            <td class="num">US$ {{ number_format($mesGlobal['totales']['monto_total_pen'] / $tipoCambio, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            @endforeach
        @endif
    </div>

    <div class="global-bloque">
        <div class="vendedor-banner">
            RESUMEN GLOBAL ANUAL DE PRODUCTOS — ADQUISICIÓN TOTAL {{ $anio }}
        </div>
        @if(empty($resumenGlobalAnualProductos))
            <div class="sin-datos">Sin productos proyectados en {{ $anio }}.</div>
        @else
            <table class="tabla-resumen">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="center">Unidad</th>
                        <th class="num">Cantidad Total Anual</th>
                        <th class="num">Precio Prom. (S/)</th>
                        <th class="num">Precio Prom. (US$)</th>
                        <th class="center">Divisa</th>
                        <th class="num">Total Anual (S/)</th>
                        <th class="num">Total Anual (US$)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($resumenGlobalAnualProductos as $prodGlobal)
                        <tr>
                            <td>{{ $prodGlobal['producto'] }}</td>
                            <td class="center">{{ $prodGlobal['unidad'] }}</td>
                            <td class="num">{{ number_format($prodGlobal['cantidad'], 2) }}</td>
                            <td class="num">S/ {{ number_format($prodGlobal['precio_pen'], 2) }}</td>
                            <td class="num">US$ {{ number_format($prodGlobal['precio_usd'], 2) }}</td>
                            <td class="center">{{ $prodGlobal['divisa'] }}</td>
                            <td class="num"><strong>S/ {{ number_format($prodGlobal['total_soles'], 2) }}</strong></td>
                            <td class="num"><strong>US$ {{ number_format($prodGlobal['total_dolares'], 2) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="num">TOTAL GLOBAL ANUAL {{ $anio }}:</td>
                        <td class="num">{{ number_format($totalesGlobales['cantidad'], 2) }}</td>
                        <td colspan="3" class="num">
                            PEN: S/ {{ number_format($totalesGlobales['monto_pen'], 2) }} |
                            USD: US$ {{ number_format($totalesGlobales['monto_usd'], 2) }} |
                            Conv.: S/ {{ number_format($totalesGlobales['monto_usd_en_pen'], 2) }}
                        </td>
                        <td class="num">S/ {{ number_format($totalesGlobales['monto_total_pen'], 2) }}</td>
                        <td class="num">US$ {{ number_format($totalesGlobales['monto_total_pen'] / $tipoCambio, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        @endif
    </div>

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
