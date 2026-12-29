<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">

        {{-- Tarjeta 1: Filtros Cruzados --}}
        <x-filament::section>
            <x-slot name="heading">
                Filtros Cruzados de Ventas
            </x-slot>
            <x-slot name="description">
                Combina cualquier filtro para responder consultas específicas (ej. Top 10 productos de un vendedor en un trimestre o mes).
            </x-slot>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 1rem; align-items: end;">
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Año</label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input.select wire:model.live="anio">
                            <option value="">Todos</option>
                            @foreach($this->anios as $a)
                                <option value="{{ $a }}">{{ $a }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Desde (opcional)</label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input type="date" wire:model.live="fecha_desde" />
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Hasta (opcional)</label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input type="date" wire:model.live="fecha_hasta" />
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Línea</label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input.select wire:model.live="linea">
                            <option value="todas">Todas</option>
                            @foreach($this->lineas as $l)
                                <option value="{{ $l }}">{{ $l }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">País</label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input.select wire:model.live="pais">
                            <option value="todos">Todos</option>
                            @foreach($this->paises as $p)
                                <option value="{{ $p }}">{{ $p }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Zona</label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input.select wire:model.live="zona">
                            <option value="todas">Todas</option>
                            @foreach($this->zonas as $z)
                                <option value="{{ $z }}">{{ $z }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Estado</label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input.select wire:model.live="estado">
                            <option value="todos">Todos</option>
                            @foreach($this->estados as $e)
                                <option value="{{ $e }}">{{ $e }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Estado Pago</label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input.select wire:model.live="estado_pago">
                            <option value="todos">Todos</option>
                            @foreach($this->estadosPago as $ep)
                                <option value="{{ $ep }}">{{ $ep }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Condición</label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input.select wire:model.live="condicion">
                            <option value="todas">Todas</option>
                            @foreach($this->condiciones as $c)
                                <option value="{{ $c }}">{{ $c }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Divisa</label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input.select wire:model.live="divisa">
                            <option value="todas">Todas (PEN + USD)</option>
                            <option value="PEN">Solo PEN (S/)</option>
                            <option value="USD">Solo USD ($)</option>
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Tipo Cambio (USD → PEN)</label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input type="number" step="0.01" min="0.01" wire:model.live.debounce.400ms="tipo_cambio" style="text-align: right; font-weight: 600;" />
                    </x-filament::input.wrapper>
                </div>
            </div>

            {{-- Meses múltiples (cuando no hay rango de fechas) --}}
            @if(! $this->fecha_desde && ! $this->fecha_hasta)
            <div style="margin-top: 1rem;">
                <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.4rem;">
                    Meses (dejar vacío para todo el año)
                </label>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    @foreach($this->meses as $numMes => $nombreMes)
                        <label style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.8rem; padding: 0.25rem 0.55rem; border: 1px solid rgba(128,128,128,0.25); border-radius: 0.375rem; cursor: pointer;">
                            <input type="checkbox" value="{{ $numMes }}" wire:model.live="meses_seleccionados" />
                            <span>{{ mb_substr($nombreMes, 0, 3) }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Selectores con búsqueda (Vendedores, Familias, Productos, Clientes) --}}
            <div style="margin-top: 1rem;">
                {{ $this->filtrosForm }}
            </div>

            {{-- Barra de Agrupación, Top N y Exportación --}}
            <div style="margin-top: 1rem; padding-top: 0.85rem; border-top: 1px solid rgba(128,128,128,0.2); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: end; gap: 0.75rem;">
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: end;">
                    <div style="width: 10.5rem;">
                        <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Agrupar por</label>
                        <x-filament::input.wrapper size="sm">
                            <x-filament::input.select wire:model.live="agrupar_por">
                                <option value="producto">Producto</option>
                                <option value="vendedor">Vendedor</option>
                                <option value="cliente">Cliente</option>
                                <option value="familia">Familia</option>
                                <option value="mes">Mes</option>
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>

                    <div style="width: 11rem;">
                        <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Ordenar por</label>
                        <x-filament::input.wrapper size="sm">
                            <x-filament::input.select wire:model.live="ordenar_por">
                                <option value="cantidad">Cantidad vendida</option>
                                <option value="monto_total_pen">Monto total (S/)</option>
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>

                    <div style="width: 8.5rem;">
                        <label style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.3rem;">Mostrar</label>
                        <x-filament::input.wrapper size="sm">
                            <x-filament::input.select wire:model.live="top_n">
                                <option value="5">Top 5</option>
                                <option value="10">Top 10</option>
                                <option value="20">Top 20</option>
                                <option value="50">Top 50</option>
                                <option value="todos">Todos</option>
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>

                    <x-filament::button wire:click="limpiarFiltros" size="sm" color="gray" icon="heroicon-o-arrow-path">
                        Limpiar
                    </x-filament::button>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    <x-filament::button wire:click="descargarExcel" size="sm" color="success" icon="heroicon-o-table-cells">
                        Exportar Excel
                    </x-filament::button>
                    <x-filament::button wire:click="descargarPdf" size="sm" color="primary" icon="heroicon-o-document-arrow-down">
                        Exportar PDF
                    </x-filament::button>
                </div>
            </div>
        </x-filament::section>

        {{-- Tarjeta 2: Resumen KPI --}}
        @php
            $resultados = $this->resultados;
            $resumen = $resultados['resumen'];
            $filas = $resultados['filas'];
        @endphp
        <x-filament::section>
            <x-slot name="heading">
                Resumen General (según filtros aplicados)
            </x-slot>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                <div style="padding: 0.85rem 1rem; border-radius: 0.65rem; border: 1px solid rgba(128,128,128,0.2);">
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.75; font-weight: 600;">Comprobantes</div>
                    <div style="font-size: 1.4rem; font-weight: 800; margin-top: 0.2rem;">{{ number_format($resumen['total_ventas']) }}</div>
                </div>
                <div style="padding: 0.85rem 1rem; border-radius: 0.65rem; border: 1px solid rgba(128,128,128,0.2);">
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.75; font-weight: 600;">Cantidad Total</div>
                    <div style="font-size: 1.4rem; font-weight: 800; margin-top: 0.2rem;">{{ number_format($resumen['total_cantidad'], 2) }}</div>
                </div>
                <div style="padding: 0.85rem 1rem; border-radius: 0.65rem; border: 1px solid rgba(128,128,128,0.2);">
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.75; font-weight: 600;">Total PEN</div>
                    <div style="font-size: 1.4rem; font-weight: 800; margin-top: 0.2rem;">S/ {{ number_format($resumen['total_pen'], 2) }}</div>
                </div>
                <div style="padding: 0.85rem 1rem; border-radius: 0.65rem; border: 1px solid rgba(128,128,128,0.2);">
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.75; font-weight: 600;">Total USD</div>
                    <div style="font-size: 1.4rem; font-weight: 800; margin-top: 0.2rem;">US$ {{ number_format($resumen['total_usd'], 2) }}</div>
                    <div style="font-size: 0.75rem; opacity: 0.75;">USD→PEN: S/ {{ number_format($resumen['total_usd_en_pen'], 2) }}</div>
                </div>
                <div style="padding: 0.85rem 1rem; border-radius: 0.65rem; border: 1px solid #03A450; background: rgba(3, 164, 80, 0.08);">
                    <div style="font-size: 0.75rem; text-transform: uppercase; color: #03A450; font-weight: 700;">Total Consolidado (S/)</div>
                    <div style="font-size: 1.4rem; font-weight: 800; color: #03A450; margin-top: 0.2rem;">S/ {{ number_format($resumen['total_general_pen'], 2) }}</div>
                </div>
            </div>
        </x-filament::section>

        {{-- Tarjeta 3: Gráfico Visual Descargable --}}
        <x-filament::section>
            <x-slot name="heading">
                Visualización Gráfica
            </x-slot>
            <x-slot name="description">
                Cambia el tipo de gráfico o descárgalo en PNG para tus presentaciones.
            </x-slot>

            <div
                x-data="{
                    chart: null,
                    renderChart(payload) {
                        if (!window.Chart || !this.$refs.canvas) return;
                        const ctx = this.$refs.canvas.getContext('2d');
                        if (this.chart) {
                            this.chart.destroy();
                        }
                        const palette = ['#03A450', '#06C764', '#395155', '#0284c7', '#f59e0b', '#8b5cf6', '#ec4899', '#14b8a6', '#ef4444', '#6366f1'];
                        const colors = payload.labels.map((_, idx) => palette[idx % palette.length]);
                        const esCircular = payload.tipo === 'pie' || payload.tipo === 'doughnut';
                        this.chart = new Chart(ctx, {
                            type: payload.tipo,
                            data: {
                                labels: payload.labels,
                                datasets: [{
                                    label: payload.metricaLabel,
                                    data: payload.values,
                                    backgroundColor: esCircular ? colors : '#03A450',
                                    borderColor: esCircular ? '#ffffff' : '#03A450',
                                    borderWidth: esCircular ? 2 : 2,
                                    tension: 0.25,
                                    fill: false
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: esCircular },
                                    title: {
                                        display: true,
                                        text: payload.metricaLabel + ' por ' + payload.titulo
                                    }
                                },
                                scales: esCircular ? {} : {
                                    y: { beginAtZero: true }
                                }
                            }
                        });
                    },
                    descargarPng() {
                        if (!this.$refs.canvas) return;
                        const canvas = this.$refs.canvas;
                        const tmp = document.createElement('canvas');
                        tmp.width = canvas.width;
                        tmp.height = canvas.height;
                        const ctx = tmp.getContext('2d');
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillRect(0, 0, tmp.width, tmp.height);
                        ctx.drawImage(canvas, 0, 0);
                        const link = document.createElement('a');
                        link.download = 'grafico_ventas_' + Date.now() + '.png';
                        link.href = tmp.toDataURL('image/png');
                        link.click();
                    }
                }">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="width: 12rem;">
                        <x-filament::input.wrapper size="sm">
                            <x-filament::input.select wire:model.live="tipo_grafico">
                                <option value="bar">Barras</option>
                                <option value="line">Líneas</option>
                                <option value="pie">Pastel</option>
                                <option value="doughnut">Dona</option>
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>

                    <x-filament::button type="button" x-on:click="descargarPng()" size="sm" color="success" icon="heroicon-o-photo">
                        Descargar Gráfico (PNG)
                    </x-filament::button>
                </div>

                <span style="display: none;" x-effect="setTimeout(() => renderChart(@js($this->datosGrafico)), 50)"></span>

                <div wire:ignore style="position: relative; height: 340px; width: 100%;">
                    <canvas x-ref="canvas"></canvas>
                </div>
            </div>
        </x-filament::section>

        {{-- Tarjeta 4: Tabla de Resultados --}}
        <x-filament::section>
            <x-slot name="heading">
                Resultados Detallados ({{ count($filas) }} registros mostrados)
            </x-slot>

            @if(count($filas) > 0)
            <div style="overflow-x: auto; margin: 0 -1rem;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                    <thead>
                        <tr style="border-bottom: 2px solid rgba(128,128,128,0.2); background: rgba(128,128,128,0.05); text-transform: uppercase; font-size: 0.75rem;">
                            <th style="padding: 0.7rem 1rem; text-align: center; width: 3rem;">#</th>
                            <th style="padding: 0.7rem 1rem; text-align: left;">{{ $this->datosGrafico['titulo'] }}</th>
                            <th style="padding: 0.7rem 1rem; text-align: left;">Fechas de Venta</th>
                            <th style="padding: 0.7rem 1rem; text-align: right;">Comprobantes</th>
                            <th style="padding: 0.7rem 1rem; text-align: right;">Cantidad</th>
                            <th style="padding: 0.7rem 1rem; text-align: right;">PEN (S/)</th>
                            <th style="padding: 0.7rem 1rem; text-align: right;">USD (US$)</th>
                            <th style="padding: 0.7rem 1rem; text-align: right;">USD → PEN</th>
                            <th style="padding: 0.7rem 1rem; text-align: right;">Total (S/)</th>
                        </tr>
                    </thead>
                        @foreach($filas as $idx => $fila)
                        @php
                            $productosDetalle = $fila['productos_detalle'] ?? [];
                            $fechasVenta = $fila['fechas_venta'] ?? [];
                        @endphp
                        <tbody x-data="{ open: false }">
                        <tr style="border-bottom: 1px solid rgba(128,128,128,0.15);">
                            <td style="padding: 0.65rem 1rem; text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                            <td style="padding: 0.65rem 1rem;">
                                <div style="font-weight: 600;">{{ $fila['etiqueta'] }}</div>
                                @if($fila['subetiqueta'] !== '')
                                <div style="font-size: 0.75rem; opacity: 0.7;">{{ $fila['subetiqueta'] }}</div>
                                @endif
                                @if(count($productosDetalle) > 0)
                                <div style="margin-top: 0.25rem; display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem;">
                                    <span style="font-size: 0.72rem; opacity: 0.75;">
                                        Top: {{ $productosDetalle[0]['producto'] }} ({{ number_format($productosDetalle[0]['cantidad'], 2) }} · {{ $productosDetalle[0]['veces'] }}x)
                                    </span>
                                    <button type="button" x-on:click="open = !open"
                                        style="font-size: 0.72rem; font-weight: 700; color: #03A450; background: none; border: none; padding: 0; cursor: pointer; text-decoration: underline;">
                                        <span x-text="open ? 'Ocultar productos' : 'Ver productos ({{ count($productosDetalle) }})'"></span>
                                    </button>
                                </div>
                                @endif
                            </td>
                            <td style="padding: 0.65rem 1rem; font-size: 0.75rem; max-width: 15rem;">
                                @if(count($fechasVenta) > 0)
                                    {{ implode(', ', array_slice($fechasVenta, 0, 5)) }}
                                    @if(count($fechasVenta) > 5)
                                        <span style="opacity: 0.7;"> (+{{ count($fechasVenta) - 5 }} más)</span>
                                    @endif
                                @else
                                    <span style="opacity: 0.5;">Sin fecha</span>
                                @endif
                            </td>
                            <td style="padding: 0.65rem 1rem; text-align: right;">{{ number_format($fila['ventas_count']) }}</td>
                            <td style="padding: 0.65rem 1rem; text-align: right; font-weight: 700;">{{ number_format($fila['cantidad'], 2) }}</td>
                            <td style="padding: 0.65rem 1rem; text-align: right;">S/ {{ number_format($fila['monto_pen'], 2) }}</td>
                            <td style="padding: 0.65rem 1rem; text-align: right;">US$ {{ number_format($fila['monto_usd'], 2) }}</td>
                            <td style="padding: 0.65rem 1rem; text-align: right; opacity: 0.8;">S/ {{ number_format($fila['monto_usd_en_pen'], 2) }}</td>
                            <td style="padding: 0.65rem 1rem; text-align: right; font-weight: 800; color: #03A450;">S/ {{ number_format($fila['monto_total_pen'], 2) }}</td>
                        </tr>
                        @if(count($productosDetalle) > 0)
                        <tr x-show="open" style="background: rgba(3, 164, 80, 0.04); border-bottom: 1px solid rgba(128,128,128,0.2);">
                            <td></td>
                            <td colspan="8" style="padding: 0.5rem 1rem 0.75rem;">
                                <table style="width: 100%; border-collapse: collapse; font-size: 0.78rem;">
                                    <thead>
                                        <tr style="border-bottom: 1px solid rgba(128,128,128,0.25); opacity: 0.8;">
                                            <th style="padding: 0.35rem 0.5rem; text-align: left;">Producto</th>
                                            <th style="padding: 0.35rem 0.5rem; text-align: center;">U.M.D.</th>
                                            <th style="padding: 0.35rem 0.5rem; text-align: left;">Fechas de Venta</th>
                                            <th style="padding: 0.35rem 0.5rem; text-align: right;">Frecuencia</th>
                                            <th style="padding: 0.35rem 0.5rem; text-align: right;">Cantidad</th>
                                            <th style="padding: 0.35rem 0.5rem; text-align: right;">Total (S/)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($productosDetalle as $prod)
                                        @php
                                            $fechasProd = $prod['fechas_venta'] ?? [];
                                        @endphp
                                        <tr style="border-bottom: 1px solid rgba(128,128,128,0.1);">
                                            <td style="padding: 0.35rem 0.5rem; font-weight: 500;">{{ $prod['producto'] }}</td>
                                            <td style="padding: 0.35rem 0.5rem; text-align: center;">{{ $prod['umd'] }}</td>
                                            <td style="padding: 0.35rem 0.5rem; font-size: 0.72rem; opacity: 0.8;">{{ count($fechasProd) > 0 ? implode(', ', $fechasProd) : 'Sin fecha' }}</td>
                                            <td style="padding: 0.35rem 0.5rem; text-align: right;">{{ $prod['veces'] }} {{ $prod['veces'] === 1 ? 'vez' : 'veces' }}</td>
                                            <td style="padding: 0.35rem 0.5rem; text-align: right; font-weight: 700;">{{ number_format($prod['cantidad'], 2) }}</td>
                                            <td style="padding: 0.35rem 0.5rem; text-align: right; font-weight: 700; color: #03A450;">S/ {{ number_format($prod['monto_total_pen'], 2) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        @endif
                        </tbody>
                        @endforeach
                </table>
            </div>
            @else
            <div style="padding: 2rem; text-align: center; opacity: 0.75; font-size: 0.875rem;">
                No se encontraron ventas con la combinación de filtros seleccionada.
            </div>
            @endif
        </x-filament::section>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <div
        x-on:imprimir-reporte-ventas.window="
            const html = $event.detail.html;
            const win = window.open('', '_blank');
            if (win) {
                win.document.open();
                win.document.write(html);
                win.document.close();
                win.focus();
                setTimeout(() => win.print(), 250);
            } else {
                const iframe = document.createElement('iframe');
                iframe.style.display = 'none';
                document.body.appendChild(iframe);
                iframe.contentDocument.open();
                iframe.contentDocument.write(html);
                iframe.contentDocument.close();
                setTimeout(() => {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                    setTimeout(() => iframe.remove(), 1000);
                }, 250);
            }
        "></div>
</x-filament-panels::page>
