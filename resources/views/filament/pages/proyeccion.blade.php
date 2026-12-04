<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">

        {{-- Tarjeta 1: Filtros de Selección --}}
        <x-filament::section>
            <x-slot name="heading">
                Filtros de Análisis y Proyección
            </x-slot>
            <x-slot name="description">
                Selecciona el vendedor, periodo histórico de ventas y el cliente para calcular la proyección.
            </x-slot>

            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem; align-items: end; margin-top: 0.5rem;">

                {{-- Vendedor --}}
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem;">
                        Vendedor Responsable
                    </label>
                    @if(auth()->user() && auth()->user()->seller_id)
                    <x-filament::input.wrapper>
                        <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0.75rem;">
                            <x-filament::icon icon="heroicon-o-user" style="width: 1.25rem; height: 1.25rem;" />
                            <span style="font-weight: 600; font-size: 0.875rem;">
                                {{ $this->vendedorActual?->nombre ?? 'Usuario Registrado' }}
                            </span>
                        </div>
                    </x-filament::input.wrapper>
                    @else
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="seller_id">
                            @foreach(\App\Models\Seller::orderBy('nombre')->get() as $s)
                            <option value="{{ $s->id }}">{{ $s->nombre }} ({{ $s->linea }})</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                    @endif
                </div>

                {{-- Año Origen --}}
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem;">
                        Año Histórico Base
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="anio_origen">
                            @foreach($this->anios as $a)
                            <option value="{{ $a }}">{{ $a }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                {{-- Mes Origen --}}
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem;">
                        Mes Histórico Base
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="mes_origen">
                            @foreach($this->meses as $num => $nombre)
                            <option value="{{ $num }}">{{ $nombre }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                {{-- Cliente --}}
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem;">
                        Cliente a Proyectar
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="customer_id">
                            <option value="">-- Seleccionar Cliente --</option>
                            @foreach($this->clientes as $c)
                            <option value="{{ $c->id }}">
                                @if($c->tiene_ventas)
                                {{ $c->razon_social }} - Con ventas ({{ $c->falta_proyectar ? 'Falta proyectar' :
                                'Proyectado' }})
                                @else
                                {{ $c->razon_social }} - Sin ventas
                                @endif
                            </option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

            </div>

            {{-- Fila resumen de periodo e incremento masivo --}}
            <div
                style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid rgba(128, 128, 128, 0.2); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                    <x-filament::badge color="info" size="lg">
                        Base: {{ $this->meses[$this->mes_origen] }} {{ $this->anio_origen }}
                    </x-filament::badge>
                    <x-filament::icon icon="heroicon-m-arrow-right" style="width: 1rem; height: 1rem; opacity: 0.6;" />
                    <x-filament::badge color="success" size="lg">
                        Proyectado a: {{ $this->meses[$this->mes_origen] }} {{ $this->anio_origen + 1 }}
                    </x-filament::badge>
                </div>

                @if(count($this->items) > 0)
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 0.875rem; opacity: 0.8;">Incremento global:</span>
                    <div style="width: 6.5rem;">
                        <x-filament::input.wrapper suffix="%" size="sm">
                            <x-filament::input type="number" step="0.5" wire:model="porcentaje_general"
                                style="text-align: center;" />
                        </x-filament::input.wrapper>
                    </div>
                    <x-filament::button wire:click="aplicarIncrementoGeneral" color="gray" size="sm">
                        Aplicar a todos
                    </x-filament::button>
                </div>
                @endif
            </div>
        </x-filament::section>

        {{-- Indicador Anual: Histórico, Proyecciones y Meta Anual --}}
        @php
        $resumen = $this->resumenAnualMeta;
        $avanceVisual = min(100, max(0, $resumen['porcentaje_avance']));
        @endphp
        <x-filament::section>
            <x-slot name="heading">
                Indicador Anual de Meta ({{ $this->anio_origen }} → {{ $this->anio_origen + 1 }})
            </x-slot>
            <x-slot name="description">
                Resumen acumulado de cantidades históricas, proyecciones registradas y avance frente a la meta anual
                asignada por el administrador.
            </x-slot>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1rem;">
                <div
                    style="padding: 0.9rem 1rem; border-radius: 0.75rem; border: 1px solid rgba(128, 128, 128, 0.2); background: rgba(59, 130, 246, 0.06);">
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.75; font-weight: 600;">
                        Total Histórico ({{ $this->anio_origen }})
                    </div>
                    <div style="font-size: 1.5rem; font-weight: 800; margin-top: 0.25rem;">
                        {{ number_format($resumen['total_historico'], 2) }}
                    </div>
                </div>

                <div
                    style="padding: 0.9rem 1rem; border-radius: 0.75rem; border: 1px solid rgba(128, 128, 128, 0.2); background: rgba(16, 185, 129, 0.08);">
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.75; font-weight: 600;">
                        Total Proyectado ({{ $this->anio_origen + 1 }})
                    </div>
                    <div style="font-size: 1.5rem; font-weight: 800; color: #10b981; margin-top: 0.25rem;">
                        {{ number_format($resumen['total_proyectado'], 2) }}
                    </div>
                </div>

                <div
                    style="padding: 0.9rem 1rem; border-radius: 0.75rem; border: 1px solid rgba(128, 128, 128, 0.2); background: rgba(128, 128, 128, 0.06);">
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.75; font-weight: 600;">
                        Meta Anual (Admin)
                    </div>
                    <div style="font-size: 1.5rem; font-weight: 800; margin-top: 0.25rem;">
                        {{ number_format($resumen['meta_anual'], 2) }}
                    </div>
                </div>

                <div
                    style="padding: 0.9rem 1rem; border-radius: 0.75rem; border: 1px solid rgba(128, 128, 128, 0.2); background: {{ $resumen['meta_anual'] > 0 && $resumen['faltante_meta'] <= 0 ? 'rgba(16, 185, 129, 0.1)' : 'rgba(245, 158, 11, 0.08)' }};">
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.75; font-weight: 600;">
                        {{ $resumen['meta_anual'] > 0 && $resumen['faltante_meta'] <= 0 ? 'Meta Superada'
                            : 'Falta para la Meta' }} </div>
                            <div
                                style="font-size: 1.5rem; font-weight: 800; margin-top: 0.25rem; color: {{ $resumen['meta_anual'] > 0 && $resumen['faltante_meta'] <= 0 ? '#10b981' : '#f59e0b' }};">
                                @if($resumen['meta_anual'] <= 0) Sin meta asignada @elseif($resumen['faltante_meta']
                                    <=0) +{{ number_format($resumen['excedente_meta'], 2) }} @else {{
                                    number_format($resumen['faltante_meta'], 2) }} @endif </div>
                            </div>
                    </div>

                    @if($resumen['meta_anual'] > 0)
                    <div style="margin-top: 1rem;">
                        <div
                            style="display: flex; justify-content: space-between; font-size: 0.8rem; margin-bottom: 0.35rem; font-weight: 600;">
                            <span>Avance hacia la meta anual</span>
                            <span>{{ number_format($resumen['porcentaje_avance'], 1) }}%</span>
                        </div>
                        <div
                            style="width: 100%; height: 0.6rem; border-radius: 9999px; background: rgba(128, 128, 128, 0.2); overflow: hidden;">
                            <div
                                style="width: {{ $avanceVisual }}%; height: 100%; background: {{ $resumen['faltante_meta'] <= 0 ? '#10b981' : '#f59e0b' }}; transition: width 0.3s ease;">
                            </div>
                        </div>
                    </div>
                    @endif
        </x-filament::section>

        {{-- Etiquetas Mensuales de Proyecciones Faltantes --}}
        @php
        $estadoMensual = $this->estadoProyeccionesMensual;
        $faltantesMesActual = $this->clientesFaltantesMesActual;
        $estadoMesSeleccionado = $estadoMensual[$this->mes_origen] ?? null;
        @endphp
        <x-filament::section>
            <x-slot name="heading">
                Control Mensual de Proyecciones ({{ $this->anio_origen }} → {{ $this->anio_origen + 1 }})
            </x-slot>
            <x-slot name="description">
                Etiquetas mensuales que indican cuántos clientes con ventas faltan por registrar su proyección. Haz clic
                en un mes o en un cliente faltante para cargarlo.
            </x-slot>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(145px, 1fr)); gap: 0.65rem;">
                @foreach($estadoMensual as $numMes => $infoMes)
                @php
                $esMesActual = $numMes === (int) $this->mes_origen;
                $colorBadge = 'gray';
                $textoBadge = 'Sin ventas';
                if ($infoMes['clientes_con_ventas'] > 0) {
                if ($infoMes['clientes_faltantes'] > 0) {
                $colorBadge = 'warning';
                $textoBadge = $infoMes['clientes_faltantes'] . ' ' . ($infoMes['clientes_faltantes'] === 1 ? 'faltante'
                : 'faltantes');
                } else {
                $colorBadge = 'success';
                $textoBadge = 'Completo';
                }
                }
                @endphp
                <button type="button" wire:click="seleccionarMes({{ $numMes }})"
                    style="text-align: left; padding: 0.6rem 0.75rem; border-radius: 0.6rem; border: {{ $esMesActual ? '2px solid #f59e0b' : '1px solid rgba(128, 128, 128, 0.2)' }}; background: {{ $esMesActual ? 'rgba(245, 158, 11, 0.08)' : 'transparent' }}; cursor: pointer; display: flex; flex-direction: column; gap: 0.35rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.25rem;">
                        <span style="font-weight: 700; font-size: 0.82rem;">{{ $infoMes['nombre'] }}</span>
                        @if($infoMes['clientes_con_ventas'] > 0)
                        <span style="font-size: 0.72rem; opacity: 0.75;">
                            {{ $infoMes['clientes_proyectados'] }}/{{ $infoMes['clientes_con_ventas'] }}
                        </span>
                        @endif
                    </div>
                    <div>
                        <x-filament::badge :color="$colorBadge" size="sm">
                            {{ $textoBadge }}
                        </x-filament::badge>
                    </div>
                </button>
                @endforeach
            </div>

            @if($estadoMesSeleccionado && $estadoMesSeleccionado['clientes_con_ventas'] > 0)
            <div
                style="margin-top: 1rem; padding-top: 0.9rem; border-top: 1px solid rgba(128, 128, 128, 0.2); display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem;">
                @if($faltantesMesActual->isNotEmpty())
                <span style="font-size: 0.82rem; font-weight: 600; opacity: 0.85;">
                    Faltan por proyectar en {{ $this->meses[$this->mes_origen] }} ({{ $faltantesMesActual->count() }}):
                </span>
                @foreach($faltantesMesActual as $clienteFaltante)
                <button type="button" wire:click="seleccionarCliente({{ $clienteFaltante->id }})"
                    style="background: none; border: none; padding: 0; cursor: pointer;">
                    <x-filament::badge color="warning" size="sm">
                        {{ $clienteFaltante->razon_social }}
                    </x-filament::badge>
                </button>
                @endforeach
                @else
                <x-filament::badge color="success" size="sm">
                    Todos los clientes con ventas de {{ $this->meses[$this->mes_origen] }} ya tienen proyección
                    registrada.
                </x-filament::badge>
                @endif
            </div>
            @endif
        </x-filament::section>

        {{-- Tarjeta 2: Tabla de Proyecciones --}}
        @if($this->customer_id && count($this->items) > 0)
        <x-filament::section>
            <x-slot name="heading">
                Detalle de Productos Vendidos y Metas de Crecimiento
            </x-slot>
            <x-slot name="description">
                Ingresa el porcentaje de crecimiento o ajusta directamente la cantidad proyectada por cada producto.
            </x-slot>

            <div style="overflow-x: auto; margin: -1rem; margin-top: 0.5rem;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                    <thead>
                        <tr
                            style="border-bottom: 2px solid rgba(128, 128, 128, 0.2); background: rgba(128, 128, 128, 0.05); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">
                            <th style="padding: 0.75rem 1rem; text-align: left;">Código</th>
                            <th style="padding: 0.75rem 1rem; text-align: left;">Producto / Detalle</th>
                            <th style="padding: 0.75rem 1rem; text-align: center;">U.M.D.</th>
                            <th style="padding: 0.75rem 1rem; text-align: right;">Venta ({{
                                $this->meses[$this->mes_origen] }} {{ $this->anio_origen }})</th>
                            <th style="padding: 0.75rem 1rem; text-align: center; width: 8.5rem;">% Incremento</th>
                            <th style="padding: 0.75rem 1rem; text-align: right; width: 11rem;">Proyectada ({{
                                $this->meses[$this->mes_origen] }} {{ $this->anio_origen + 1 }})</th>
                            <th style="padding: 0.75rem 1rem; text-align: center; width: 7rem;">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $totalHistorico = 0;
                        $totalProyectado = 0;
                        @endphp
                        @foreach($this->items as $index => $item)
                        @php
                        $totalHistorico += (float) $item['cantidad_historica'];
                        $totalProyectado += (float) $item['cantidad_proyectada'];
                        @endphp
                        <tr style="border-bottom: 1px solid rgba(128, 128, 128, 0.15);">
                            <td
                                style="padding: 0.75rem 1rem; font-family: monospace; font-size: 0.8rem; font-weight: 600;">
                                {{ $item['codigo'] }}
                            </td>
                            <td style="padding: 0.75rem 1rem; font-weight: 500;">
                                {{ $item['detalle'] }}
                            </td>
                            <td style="padding: 0.75rem 1rem; text-align: center; font-size: 0.8rem; opacity: 0.8;">
                                {{ $item['umd'] }}
                            </td>
                            <td style="padding: 0.75rem 1rem; text-align: right; font-weight: 600;">
                                {{ number_format($item['cantidad_historica'], 2) }}
                            </td>
                            <td style="padding: 0.5rem 1rem; text-align: center;">
                                <div style="max-width: 6.5rem; margin: 0 auto;">
                                    <x-filament::input.wrapper suffix="%" size="sm">
                                        <x-filament::input type="number" step="0.1"
                                            wire:model.live.debounce.400ms="items.{{ $index }}.porcentaje_incremento"
                                            style="text-align: center;" />
                                    </x-filament::input.wrapper>
                                </div>
                            </td>
                            <td style="padding: 0.5rem 1rem; text-align: right;">
                                <div style="max-width: 9.5rem; margin-left: auto;">
                                    <x-filament::input.wrapper size="sm">
                                        <x-filament::input type="number" step="0.01"
                                            wire:model.live.debounce.400ms="items.{{ $index }}.cantidad_proyectada"
                                            style="text-align: right; font-weight: 700; color: #10b981;" />
                                    </x-filament::input.wrapper>
                                </div>
                            </td>
                            <td style="padding: 0.75rem 1rem; text-align: center;">
                                @if($item['is_saved'])
                                <x-filament::badge color="success" size="sm">
                                    Guardado
                                </x-filament::badge>
                                @else
                                <x-filament::badge color="warning" size="sm">
                                    Pendiente
                                </x-filament::badge>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr
                            style="border-top: 2px solid rgba(128, 128, 128, 0.25); background: rgba(128, 128, 128, 0.05); font-weight: 700;">
                            <td colspan="3"
                                style="padding: 0.75rem 1rem; text-align: right; text-transform: uppercase; font-size: 0.75rem;">
                                Totales:
                            </td>
                            <td style="padding: 0.75rem 1rem; text-align: right; font-size: 0.95rem;">
                                {{ number_format($totalHistorico, 2) }}
                            </td>
                            <td style="padding: 0.75rem 1rem; text-align: center; font-size: 0.8rem; opacity: 0.8;">
                                @if($totalHistorico > 0)
                                +{{ number_format((($totalProyectado - $totalHistorico) / $totalHistorico) * 100, 1) }}%
                                prom.
                                @endif
                            </td>
                            <td
                                style="padding: 0.75rem 1rem; text-align: right; font-size: 1.1rem; color: #10b981; font-weight: 800;">
                                {{ number_format($totalProyectado, 2) }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Pie con botón de guardado --}}
            <div
                style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid rgba(128, 128, 128, 0.2); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <span style="font-size: 0.8rem; opacity: 0.7;">
                    Al guardar se registrarán las proyecciones en la base de datos para {{
                    $this->meses[$this->mes_origen] }} {{ $this->anio_origen + 1 }}.
                </span>
                <x-filament::button wire:click="guardar" size="lg" icon="heroicon-o-check" color="success">
                    Guardar Proyecciones
                </x-filament::button>
            </div>
        </x-filament::section>
        @elseif($this->customer_id)
        <x-filament::section>
            <x-filament::empty-state icon="heroicon-o-shopping-bag" heading="No se registraron ventas en este periodo"
                description="El cliente seleccionado no tiene compras registradas con este vendedor en {{ $this->meses[$this->mes_origen] }} {{ $this->anio_origen }}. Prueba seleccionando otro mes o un cliente con ventas." />
        </x-filament::section>
        @else
        <x-filament::section>
            <x-filament::empty-state icon="heroicon-o-user-group" heading="Selecciona un cliente para comenzar"
                description="Elige el año, mes y cliente en los filtros superiores para cargar el detalle de productos vendidos y proyectar su incremento." />
        </x-filament::section>
        @endif

    </div>
</x-filament-panels::page>
