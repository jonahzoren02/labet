<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">

        {{-- Tarjeta 1: Filtros de Selección --}}
        <x-filament::section>
            <x-slot name="heading">
                Filtros de Proyección
            </x-slot>
            <x-slot name="description">
                Selecciona el año, mes y cualquiera de tus clientes para registrar sus productos proyectados.
            </x-slot>

            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1.25rem; align-items: end; margin-top: 0.5rem;">

                {{-- Línea de Ventas (solo Admin) --}}
                @if($this->esAdmin)
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem;">
                        Línea de Ventas
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="linea">
                            <option value="todas">Todas las líneas</option>
                            @foreach($this->lineas as $l)
                            <option value="{{ $l }}">{{ $l }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>
                @endif

                {{-- Vendedor --}}
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem;">
                        Vendedor Responsable
                    </label>
                    @if(! $this->esAdmin)
                    <x-filament::input.wrapper>
                        <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0.75rem;">
                            <x-filament::icon icon="heroicon-o-user" style="width: 1.25rem; height: 1.25rem;" />
                            <span style="font-weight: 600; font-size: 0.875rem;">
                                {{ $this->vendedorActual?->nombre ?? 'Sin vendedor asignado' }}
                            </span>
                        </div>
                    </x-filament::input.wrapper>
                    @else
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="seller_id">
                            @foreach($this->vendedoresFiltrados as $s)
                            <option value="{{ $s->id }}">{{ $s->nombre }} ({{ $s->linea }})</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                    @endif
                </div>

                {{-- Año a Proyectar --}}
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem;">
                        Año a Proyectar
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="anio">
                            @foreach($this->anios as $a)
                            <option value="{{ $a }}">{{ $a }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                {{-- Mes a Proyectar --}}
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem;">
                        Mes a Proyectar
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="mes">
                            @foreach($this->meses as $num => $nombre)
                            <option value="{{ $num }}">{{ $nombre }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                {{-- Cliente --}}
                <div>
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.375rem;">
                        <label style="font-size: 0.875rem; font-weight: 500;">
                            Cliente
                        </label>
                        @if($this->seller_id)
                        <button type="button" wire:click="abrirModalNuevoCliente"
                            style="font-size: 0.78rem; font-weight: 600; color: #f59e0b; background: none; border: none; cursor: pointer; padding: 0;">
                            + Nuevo cliente
                        </button>
                        @endif
                    </div>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="customer_id">
                            <option value="">-- Seleccionar Cliente --</option>
                            @foreach($this->clientes as $c)
                            <option value="{{ $c->id }}"
                                style="color: {{ $c->productos_proyectados > 0 ? '#16a34a' : '#dc2626' }}; font-weight: {{ $c->productos_proyectados > 0 ? '600' : '400' }};">
                                {{ $c->razon_social }}
                                @if($c->productos_proyectados > 0)
                                ({{ $c->productos_proyectados }} prod. · {{ number_format($c->cantidad_proyectada_mes,
                                2) }})
                                @else
                                (Sin proyecciones)
                                @endif
                            </option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                {{-- Tipo de cambio USD -> PEN --}}
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem;">
                        Tipo de Cambio (USD → PEN)
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input type="number" step="0.01" min="0.01"
                            wire:model.live.debounce.400ms="tipo_cambio" style="text-align: right; font-weight: 600;" />
                    </x-filament::input.wrapper>
                </div>
            </div>

            {{-- Descarga de Reporte Anual --}}
            <div
                style="margin-top: 1rem; padding-top: 0.85rem; border-top: 1px solid rgba(128, 128, 128, 0.2); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: end; gap: 0.75rem;">
                @if($this->esAdmin)
                <div style="flex: 1; min-width: 260px;">
                    {{ $this->vendedoresReporteForm }}
                </div>
                @else
                <span style="font-size: 0.8rem; opacity: 0.75;">
                    Descargar resumen mensual (cantidad y monto) y total anual para {{ $this->anio }}:
                </span>
                @endif
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    @if(! $this->esAdmin && $this->seller_id)
                    <x-filament::button wire:click="descargarCsv(false)" size="sm" color="success"
                        icon="heroicon-o-arrow-down-tray">
                        Descargar CSV
                    </x-filament::button>
                    <x-filament::button wire:click="descargarPdf(false)" size="sm" color="gray"
                        icon="heroicon-o-document-arrow-down">
                        Descargar PDF
                    </x-filament::button>
                    @elseif($this->esAdmin)
                    @if($this->seller_id)
                    <x-filament::button wire:click="descargarCsv(false)" size="sm" color="success"
                        icon="heroicon-o-arrow-down-tray">
                        CSV Vendedor
                    </x-filament::button>
                    <x-filament::button wire:click="descargarPdf(false)" size="sm" color="gray"
                        icon="heroicon-o-document-arrow-down">
                        PDF Vendedor
                    </x-filament::button>
                    @endif
                    <x-filament::button wire:click="descargarCsv(true)" size="sm" color="primary"
                        icon="heroicon-o-arrow-down-tray">
                        CSV Global
                    </x-filament::button>
                    <x-filament::button wire:click="descargarPdf(true)" size="sm" color="primary"
                        icon="heroicon-o-document-arrow-down">
                        PDF Global
                    </x-filament::button>
                    <x-filament::button wire:click="descargarDetalleExcel" size="sm" color="warning"
                        icon="heroicon-o-table-cells">
                        Excel Detallado
                    </x-filament::button>
                    <x-filament::button wire:click="descargarDetallePdf" size="sm" color="warning"
                        icon="heroicon-o-document-text">
                        PDF Detallado
                    </x-filament::button>
                    @endif
                </div>
            </div>
        </x-filament::section>

        {{-- Tarjeta 2: Indicador Anual en Tiempo Real --}}
        @php
        $resumen = $this->resumenAnualMeta;
        $avanceVisual = min(100, max(0, $resumen['porcentaje_avance']));
        @endphp
        <x-filament::section>
            <x-slot name="heading">
                Avance en Tiempo Real vs. Meta Anual ({{ $this->anio }})
            </x-slot>
            <x-slot name="description">
                Seguimiento en vivo de lo proyectado frente a la meta anual asignada por el administrador (con
                referencia de lo vendido en {{ $this->anio - 1 }}).
            </x-slot>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div
                    style="padding: 0.9rem 1rem; border-radius: 0.75rem; border: 1px solid rgba(128, 128, 128, 0.2); background: rgba(59, 130, 246, 0.06);">
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.75; font-weight: 600;">
                        Vendido en {{ $this->anio - 1 }} (Ref.)
                    </div>
                    <div style="font-size: 1.5rem; font-weight: 800; margin-top: 0.25rem;">
                        {{ number_format($resumen['total_vendido_anio'], 2) }}
                    </div>
                    <div style="font-size: 0.8rem; opacity: 0.75; font-weight: 600; margin-top: 0.15rem;">
                        Monto: S/ {{ number_format($resumen['total_vendido_monto'], 2) }}
                    </div>
                </div>

                <div
                    style="padding: 0.9rem 1rem; border-radius: 0.75rem; border: 1px solid rgba(128, 128, 128, 0.2); background: rgba(16, 185, 129, 0.08);">
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.75; font-weight: 600;">
                        Proyectado {{ $this->anio }} (En vivo)
                    </div>
                    <div style="font-size: 1.5rem; font-weight: 800; color: #10b981; margin-top: 0.25rem;">
                        {{ number_format($resumen['total_proyectado_tiempo_real'], 2) }}
                    </div>
                    <div style="font-size: 0.78rem; font-weight: 600; margin-top: 0.2rem; opacity: 0.85;">
                        PEN: S/ {{ number_format($resumen['total_proyectado_monto_pen_tiempo_real'], 2) }} ·
                        USD: US$ {{ number_format($resumen['total_proyectado_monto_usd_tiempo_real'], 2) }}
                    </div>
                    <div style="font-size: 0.75rem; opacity: 0.75; margin-top: 0.1rem;">
                        USD→PEN (TC {{ number_format($this->tipo_cambio, 2) }}): S/ {{ number_format($resumen['total_proyectado_usd_en_pen'], 2) }}
                    </div>
                    <div style="font-size: 0.82rem; color: #10b981; font-weight: 700; margin-top: 0.15rem;">
                        Total S/: S/ {{ number_format($resumen['total_proyectado_monto_tiempo_real'], 2) }}
                    </div>
                </div>

                <div
                    style="padding: 0.9rem 1rem; border-radius: 0.75rem; border: 1px solid rgba(128, 128, 128, 0.2); background: rgba(128, 128, 128, 0.06);">
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.75; font-weight: 600;">
                        Meta Anual {{ $this->anio }} (Admin)
                    </div>
                    @if($this->esAdmin && $this->seller_id)
                    <div style="display: flex; gap: 0.5rem; align-items: center; margin-top: 0.35rem;">
                        <x-filament::input.wrapper size="sm" style="flex: 1;">
                            <x-filament::input type="number" step="0.01" min="0" wire:model="meta_anual_input" />
                        </x-filament::input.wrapper>
                        <x-filament::button wire:click="guardarMetaAnual" size="sm" color="primary">
                            Guardar
                        </x-filament::button>
                    </div>
                    @else
                    <div style="font-size: 1.5rem; font-weight: 800; margin-top: 0.25rem;">
                        {{ number_format($resumen['meta_anual'], 2) }}
                    </div>
                    @endif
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

        {{-- Tarjeta 3: Cantidad de Productos Proyectados por Mes --}}
        <x-filament::section>
            <x-slot name="heading">
                Productos Proyectados por Mes ({{ $this->anio }})
            </x-slot>
            <x-slot name="description">
                Cantidad total proyectada y número de productos registrados en cada mes. Haz clic en un mes para editar
                sus proyecciones.
            </x-slot>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 0.65rem;">
                @foreach($this->resumenMensual as $numMes => $infoMes)
                @php
                $esMesActual = $numMes === (int) $this->mes;
                $tieneProyeccion = $infoMes['productos_count'] > 0;
                @endphp
                <button type="button" wire:click="seleccionarMes({{ $numMes }})"
                    style="text-align: left; padding: 0.65rem 0.75rem; border-radius: 0.6rem; border: {{ $esMesActual ? '2px solid #f59e0b' : '1px solid rgba(128, 128, 128, 0.2)' }}; background: {{ $esMesActual ? 'rgba(245, 158, 11, 0.08)' : 'transparent' }}; cursor: pointer; display: flex; flex-direction: column; gap: 0.3rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-weight: 700; font-size: 0.85rem;">{{ $infoMes['nombre'] }}</span>
                        {{-- <span style="font-size: 0.72rem; opacity: 0.75;">
                            {{ $infoMes['clientes_count'] }} {{ $infoMes['clientes_count'] === 1 ? 'cli.' : 'clis.' }}
                        </span> --}}
                    </div>
                    <div
                        style="font-size: 1rem; font-weight: 800; color: {{ $tieneProyeccion ? '#10b981' : 'inherit' }}; opacity: {{ $tieneProyeccion ? '1' : '0.45' }};">
                        {{ number_format($infoMes['cantidad_proyectada'], 2) }}
                    </div>
                    <div
                        style="font-size: 0.75rem; font-weight: 600; opacity: {{ $tieneProyeccion ? '0.85' : '0.45' }};">
                        PEN: S/ {{ number_format($infoMes['monto_pen'], 2) }}
                    </div>
                    <div
                        style="font-size: 0.75rem; font-weight: 600; opacity: {{ $tieneProyeccion ? '0.85' : '0.45' }};">
                        USD: US$ {{ number_format($infoMes['monto_usd'], 2) }}
                    </div>
                    <div
                        style="font-size: 0.72rem; opacity: {{ $tieneProyeccion ? '0.75' : '0.4' }};">
                        USD→PEN: S/ {{ number_format($infoMes['monto_usd_en_pen'], 2) }}
                    </div>
                    <div
                        style="font-size: 0.78rem; font-weight: 700; color: {{ $tieneProyeccion ? '#10b981' : 'inherit' }}; opacity: {{ $tieneProyeccion ? '0.95' : '0.45' }};">
                        Total: S/ {{ number_format($infoMes['monto_total_pen'], 2) }}
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.35rem;">
                        <x-filament::badge :color="$tieneProyeccion ? 'success' : 'gray'" size="sm">
                            {{ $infoMes['clientes_count'] }} {{ $infoMes['clientes_count'] === 1 ? 'cliente' :
                            'clientes' }}
                        </x-filament::badge>
                        <x-filament::badge :color="$tieneProyeccion ? 'success' : 'gray'" size="sm">
                            {{ $infoMes['productos_count'] }} {{ $infoMes['productos_count'] === 1 ? 'producto' :
                            'productos' }}
                        </x-filament::badge>
                    </div>
                </button>
                @endforeach
            </div>

            @php
            $clientesConProyeccion = $this->clientes->where('productos_proyectados', '>', 0);
            @endphp

            @if($clientesConProyeccion->isNotEmpty())
            <div style="margin-top: 1rem; padding-top: 0.85rem; border-top: 1px solid rgba(128, 128, 128, 0.2);">
                <div style="font-size: 0.8rem; font-weight: 600; margin-bottom: 0.5rem;">
                    Clientes con proyecciones en {{ $this->meses[$this->mes] }} ({{ $clientesConProyeccion->count() }}):
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    @foreach($clientesConProyeccion as $clienteProy)
                    @php
                    $esClienteSeleccionado = (int) $this->customer_id === $clienteProy->id;
                    @endphp
                    <button type="button" wire:click="seleccionarCliente({{ $clienteProy->id }})"
                        style="background: none; border: none; padding: 0; cursor: pointer; border-radius: 0.375rem; {{ $esClienteSeleccionado ? 'outline: 2px solid #10b981; outline-offset: 2px;' : '' }}">
                        <x-filament::badge color="success" size="md">
                            {{ $clienteProy->razon_social }} ({{ $clienteProy->productos_proyectados }})
                        </x-filament::badge>
                    </button>
                    @endforeach
                </div>
            </div>
            @endif
        </x-filament::section>

        {{-- Tarjeta 4: Catálogo y Tabla de Productos del Cliente --}}
        @if($this->customer_id)
        <x-filament::section>
            <x-slot name="heading">
                Productos Proyectados ({{ $this->clientes->firstWhere('id', (int) $this->customer_id)?->razon_social }})
                — {{ $this->meses[$this->mes] }} {{ $this->anio }}
            </x-slot>
            <x-slot name="description">
                Agrega cualquier producto del catálogo y ajusta la cantidad proyectada para el cliente seleccionado.
            </x-slot>

            {{-- Barra para agregar producto --}}
            <div
                style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: end; padding-bottom: 1rem; border-bottom: 1px solid rgba(128, 128, 128, 0.2);">
                <div style="flex: 1; min-width: 240px;">
                    {{ $this->productoForm }}
                </div>

                <div style="width: 9rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 0.3rem;">
                        Cantidad
                    </label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input type="number" min="0" wire:model="nueva_cantidad_proyectada"
                            style="text-align: right;" {{ $attributes->merge([
                            'class' => '[appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none
                            [&::-webkit-inner-spin-button]:appearance-none',
                            'x-on:keydown.up.prevent' => '',
                            'x-on:keydown.down.prevent' => '',
                            'x-on:wheel.prevent' => '$el.blur()',
                            ]) }}/>
                    </x-filament::input.wrapper>
                </div>

                <div style="width: 9rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 0.3rem;">
                        Precio
                    </label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input type="number" min="0" wire:model="nuevo_precio" style="text-align: right;" {{
                            $attributes->merge([
                            'class' => '[appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none
                            [&::-webkit-inner-spin-button]:appearance-none',
                            'x-on:keydown.up.prevent' => '',
                            'x-on:keydown.down.prevent' => '',
                            'x-on:wheel.prevent' => '$el.blur()',
                            ]) }}/>
                    </x-filament::input.wrapper>
                </div>

                <div style="width: 7.5rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 0.3rem;">
                        Divisa
                    </label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input.select wire:model="nueva_divisa">
                            <option value="PEN">PEN (S/)</option>
                            <option value="USD">USD ($)</option>
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div style="width: 9rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 0.3rem;">
                        Subtotal
                    </label>
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input type="text" readonly
                            x-bind:value="($wire.nueva_divisa === 'USD' ? 'US$ ' : 'S/ ') + (Number($wire.nueva_cantidad_proyectada || 0) * Number($wire.nuevo_precio || 0)).toFixed(2)"
                            style="text-align: right; font-weight: 700; opacity: 0.85;" />
                    </x-filament::input.wrapper>
                </div>

                <x-filament::button wire:click="agregarProducto" color="primary" icon="heroicon-o-plus" size="sm">
                    Agregar producto
                </x-filament::button>
            </div>

            @if(count($this->items) > 0)
            <div style="overflow-x: auto; margin: 0 -1rem; margin-top: 0.75rem;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                    <thead>
                        <tr
                            style="border-bottom: 2px solid rgba(128, 128, 128, 0.2); background: rgba(128, 128, 128, 0.05); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">
                            <th style="padding: 0.75rem 1rem; text-align: left;">Código</th>
                            <th style="padding: 0.75rem 1rem; text-align: left;">Producto / Detalle</th>
                            <th style="padding: 0.75rem 1rem; text-align: center;">U.M.D.</th>
                            <th style="padding: 0.75rem 1rem; text-align: right; width: 11rem;">Cantidad Proyectada</th>
                            <th style="padding: 0.75rem 1rem; text-align: center; width: 7.5rem;">Divisa</th>
                            <th style="padding: 0.75rem 1rem; text-align: right; width: 10rem;">Precio</th>
                            <th style="padding: 0.75rem 1rem; text-align: right; width: 10rem;">Total</th>
                            <th style="padding: 0.75rem 1rem; text-align: center; width: 7rem;">Estado</th>
                            <th style="padding: 0.75rem 1rem; text-align: center; width: 5rem;">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $totalClienteMes = 0;
                        $totalMontoPenClienteMes = 0;
                        $totalMontoUsdClienteMes = 0;
                        @endphp
                        @foreach($this->items as $index => $item)
                        @php
                        $cantidadItem = (float) $item['cantidad_proyectada'];
                        $precioItem = (float) ($item['precio'] ?? 0);
                        $divisaItem = ($item['divisa'] ?? 'PEN') === 'USD' ? 'USD' : 'PEN';
                        $subtotalItem = $cantidadItem * $precioItem;
                        $totalClienteMes += $cantidadItem;
                        if ($divisaItem === 'USD') {
                            $totalMontoUsdClienteMes += $subtotalItem;
                        } else {
                            $totalMontoPenClienteMes += $subtotalItem;
                        }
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
                            <td style="padding: 0.5rem 1rem; text-align: right;">
                                <div style="max-width: 9.5rem; margin-left: auto;">
                                    <x-filament::input.wrapper size="sm">
                                        <x-filament::input type="number" min="0"
                                            wire:model.live.debounce.400ms="items.{{ $index }}.cantidad_proyectada"
                                            style="text-align: right; font-weight: 700; color: #10b981;" {{
                                            $attributes->merge([
                                            'class' => '[appearance:textfield]
                                            [&::-webkit-outer-spin-button]:appearance-none
                                            [&::-webkit-inner-spin-button]:appearance-none',
                                            'x-on:keydown.up.prevent' => '',
                                            'x-on:keydown.down.prevent' => '',
                                            'x-on:wheel.prevent' => '$el.blur()',
                                            ]) }}/>
                                    </x-filament::input.wrapper>
                                </div>
                            </td>
                            <td style="padding: 0.5rem 1rem; text-align: center;">
                                <x-filament::input.wrapper size="sm">
                                    <x-filament::input.select wire:model.live="items.{{ $index }}.divisa">
                                        <option value="PEN">PEN</option>
                                        <option value="USD">USD</option>
                                    </x-filament::input.select>
                                </x-filament::input.wrapper>
                            </td>
                            <td style="padding: 0.5rem 1rem; text-align: right;">
                                <div style="max-width: 8.5rem; margin-left: auto;">
                                    <x-filament::input.wrapper size="sm">
                                        <x-filament::input type="number" min="0"
                                            wire:model.live.debounce.400ms="items.{{ $index }}.precio"
                                            style="text-align: right; font-weight: 700;" {{ $attributes->merge([
                                            'class' => '[appearance:textfield]
                                            [&::-webkit-outer-spin-button]:appearance-none
                                            [&::-webkit-inner-spin-button]:appearance-none',
                                            'x-on:keydown.up.prevent' => '',
                                            'x-on:keydown.down.prevent' => '',
                                            'x-on:wheel.prevent' => '$el.blur()',
                                            ]) }}/>
                                    </x-filament::input.wrapper>
                                </div>
                            </td>
                            <td style="padding: 0.75rem 1rem; text-align: right; font-weight: 700;">
                                {{ $divisaItem === 'USD' ? 'US$' : 'S/' }} {{ number_format($subtotalItem, 2) }}
                            </td>
                            <td style="padding: 0.75rem 1rem; text-align: center;">
                                @if($item['is_saved'])
                                <x-filament::badge color="success" size="sm">Guardado</x-filament::badge>
                                @else
                                <x-filament::badge color="warning" size="sm">Pendiente</x-filament::badge>
                                @endif
                            </td>
                            <td style="padding: 0.75rem 1rem; text-align: center;">
                                <button type="button" wire:click="quitarProducto({{ $index }})" title="Quitar producto"
                                    style="color: #ef4444; background: none; border: none; cursor: pointer; font-size: 0.8rem; font-weight: 600;">
                                    Quitar
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        @php
                        $tcActual = max(0.01, (float) $this->tipo_cambio);
                        $usdEnPenClienteMes = $totalMontoUsdClienteMes * $tcActual;
                        $totalGeneralPenClienteMes = $totalMontoPenClienteMes + $usdEnPenClienteMes;
                        @endphp
                        <tr
                            style="border-top: 2px solid rgba(128, 128, 128, 0.25); background: rgba(128, 128, 128, 0.05); font-weight: 700;">
                            <td colspan="3"
                                style="padding: 0.75rem 1rem; text-align: right; text-transform: uppercase; font-size: 0.75rem;">
                                Total Cliente ({{ $this->meses[$this->mes] }} {{ $this->anio }}):
                            </td>
                            <td
                                style="padding: 0.75rem 1rem; text-align: right; font-size: 1.1rem; color: #10b981; font-weight: 800;">
                                {{ number_format($totalClienteMes, 2) }}
                            </td>
                            <td colspan="2"></td>
                            <td style="padding: 0.75rem 1rem; text-align: right; font-size: 0.85rem; font-weight: 700;">
                                <div>PEN: S/ {{ number_format($totalMontoPenClienteMes, 2) }}</div>
                                <div>USD: US$ {{ number_format($totalMontoUsdClienteMes, 2) }}</div>
                                <div style="font-size: 0.75rem; opacity: 0.75;">USD→PEN (TC {{ number_format($tcActual, 2) }}): S/ {{ number_format($usdEnPenClienteMes, 2) }}</div>
                                <div style="color: #10b981; font-size: 0.95rem; font-weight: 800; margin-top: 0.15rem;">
                                    Total S/: S/ {{ number_format($totalGeneralPenClienteMes, 2) }}
                                </div>
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div
                style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid rgba(128, 128, 128, 0.2); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <span style="font-size: 0.8rem; opacity: 0.7;">
                    Se guardarán las proyecciones para {{ $this->meses[$this->mes] }} {{ $this->anio }}.
                </span>
                <x-filament::button wire:click="guardar" size="lg" icon="heroicon-o-check" color="success">
                    Guardar Proyecciones
                </x-filament::button>
            </div>
            @else
            <div style="padding: 2rem 1rem; text-align: center; opacity: 0.75; font-size: 0.875rem;">
                Este cliente aún no tiene productos proyectados en {{ $this->meses[$this->mes] }} {{ $this->anio }}. Usa
                el selector superior para agregar productos.
            </div>
            @endif
        </x-filament::section>
        @else
        <x-filament::section>
            <x-filament::empty-state icon="heroicon-o-user-group" heading="Selecciona o crea un cliente"
                description="Elige uno de tus clientes en el selector superior o crea uno nuevo con '+ Nuevo cliente' para comenzar a proyectar productos." />
        </x-filament::section>
        @endif

        {{-- Modal Rápido: Crear Cliente --}}
        @if($mostrarModalCliente)
        <div
            style="position: fixed; inset: 0; z-index: 50; background: rgba(0, 0, 0, 0.55); display: flex; align-items: center; justify-content: center; padding: 1rem;">
            <div style="width: 100%; max-width: 28rem;">
                <x-filament::section>
                    <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 0.25rem;">Nuevo Cliente</h3>
                    <p style="font-size: 0.8rem; opacity: 0.75; margin-bottom: 1rem;">
                        Se asignará automáticamente a {{ $this->vendedorActual?->nombre }}.
                    </p>

                    <div style="display: flex; flex-direction: column; gap: 0.85rem;">
                        <div>
                            <label
                                style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.25rem;">Razón
                                Social *</label>
                            <x-filament::input.wrapper size="sm">
                                <x-filament::input type="text" wire:model="nuevo_cliente_razon_social" />
                            </x-filament::input.wrapper>
                            @error('nuevo_cliente_razon_social')
                            <span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label
                                style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.25rem;">RUC
                                / Documento</label>
                            <x-filament::input.wrapper size="sm">
                                <x-filament::input type="text" wire:model="nuevo_cliente_ruc" />
                            </x-filament::input.wrapper>
                        </div>

                        <div>
                            <label
                                style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.25rem;">País
                                *</label>
                            <x-filament::input.wrapper size="sm">
                                <x-filament::input type="text" wire:model="nuevo_cliente_pais" />
                            </x-filament::input.wrapper>
                            @error('nuevo_cliente_pais')
                            <span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label
                                style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.25rem;">Teléfono</label>
                            <x-filament::input.wrapper size="sm">
                                <x-filament::input type="text" wire:model="nuevo_cliente_telefono" />
                            </x-filament::input.wrapper>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.25rem;">
                        <x-filament::button wire:click="cerrarModalNuevoCliente" color="gray" size="sm">
                            Cancelar
                        </x-filament::button>
                        <x-filament::button wire:click="crearClienteRapido" color="success" size="sm">
                            Crear y seleccionar
                        </x-filament::button>
                    </div>
                </x-filament::section>
            </div>
        </div>
        @endif

    </div>

    <div
        x-on:imprimir-proyeccion-pdf.window="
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