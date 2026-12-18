<x-filament-panels::page>
    <style>
        .labet-dash-stack {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .labet-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            border-radius: 1rem;
            padding: 1.5rem 1.75rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        }

        .labet-banner-kicker {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #34d399;
        }

        .labet-banner-title {
            margin: 0.35rem 0 0;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .labet-banner-sub {
            margin: 0.25rem 0 0;
            font-size: 0.875rem;
            color: #cbd5e1;
        }

        .labet-unit-label {
            margin: 0 0 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #6b7280;
        }

        .labet-unit-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 0.75rem;
        }

        .labet-section-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .labet-section-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .labet-controls-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
        }

        .labet-select-box {
            width: 10rem;
        }

        .labet-tops-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(420px, 1fr));
            gap: 1.5rem;
        }
    </style>

    <div class="labet-dash-stack">
        {{-- Banner superior --}}
        <div class="labet-banner">
            <div>
                <div class="labet-banner-kicker">
                    LABET · Business Intelligence
                </div>
                <h1 class="labet-banner-title">
                    Panel de gestión comercial
                </h1>
                <p class="labet-banner-sub">
                    Visión estratégica · Resultados · Rentabilidad
                </p>
            </div>

            <x-filament::badge color="success" size="sm">
                {{ $unidadNegocio }}
            </x-filament::badge>
        </div>

        {{-- Selector de Unidad de Negocio + Divisa y Tipo de Cambio --}}
        <div class="labet-section-header" style="align-items: flex-end;">
            <div style="flex: 1 1 520px;">
                <p class="labet-unit-label">Unidad de negocio</p>
                <div class="labet-unit-grid">
                    @foreach ($this->businessUnits as $unit)
                    <x-filament::button wire:click="setUnidadNegocio('{{ $unit }}')"
                        :color="$unidadNegocio === $unit ? 'success' : 'gray'" :outlined="$unidadNegocio !== $unit"
                        size="lg" style="width: 100%; justify-content: center;">
                        @if ($unidadNegocio === $unit)
                        ✓
                        @endif
                        {{ $unit }}
                    </x-filament::button>
                    @endforeach
                </div>
            </div>


        </div>

        <div class="labet-controls-row">
                <div>
                    <p class="labet-unit-label">Divisa</p>
                    <div class="labet-select-box" style="width: 13rem;">
                        <x-filament::input.wrapper>
                            <x-filament::input.select wire:model.live="divisa">
                                <option value="Consolidado">Condensado (S/)</option>
                                @foreach ($this->availableCurrencies as $currency)
                                <option value="{{ $currency }}">{{ $currency }}</option>
                                @endforeach
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>
                </div>

                <div>
                    <p class="labet-unit-label">Tipo de cambio (S/)</p>
                    <div class="labet-select-box" style="width: 8.5rem;">
                        <x-filament::input.wrapper>
                            <x-filament::input type="number" step="0.01" min="0.01"
                                wire:model.live.debounce.400ms="tipoCambio" />
                        </x-filament::input.wrapper>
                    </div>
                </div>
            </div>

        {{-- Resumen Anual + Selector de Año --}}
        <div class="labet-dash-stack">
            <div class="labet-section-header">
                <h2 class="labet-section-title">Resumen anual</h2>

                <div class="labet-select-box">
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="anio">
                            @foreach ($this->availableYears as $year)
                            <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>
            </div>

            @livewire(\App\Filament\Widgets\AnnualSummaryStatsWidget::class, [
            'unidadNegocio' => $unidadNegocio,
            'anio' => $anio,
            'divisa' => $divisa,
            'tipoCambio' => $tipoCambio,
            ])
        </div>

        {{-- Gráfico Anual --}}
        @livewire(\App\Filament\Widgets\AnnualSalesChartWidget::class, [
        'unidadNegocio' => $unidadNegocio,
        'anio' => $anio,
        'divisa' => $divisa,
        'tipoCambio' => $tipoCambio,
        ])

        {{-- Resumen Ejecutivo + Selector de Mes + Comparador --}}
        <div class="labet-dash-stack">
            <div class="labet-section-header">
                <div>
                    <h2 class="labet-section-title">Resumen ejecutivo</h2>
                    <p style="margin: 0; font-size: 0.75rem; font-style: italic; color: #6b7280;">
                        Comparador
                    </p>
                </div>

                <div class="labet-controls-row">
                    <div class="labet-select-box">
                        <x-filament::input.wrapper>
                            <x-filament::input.select wire:model.live="mes">
                                @foreach ($this->getMonths() as $num => $label)
                                <option value="{{ $num }}">{{ $label }}</option>
                                @endforeach
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>

                    <div style="display: flex; gap: 0.25rem;">
                        <x-filament::button wire:click="setComparador('mes_anterior')"
                            :color="$comparador === 'mes_anterior' ? 'danger' : 'gray'"
                            :outlined="$comparador !== 'mes_anterior'" size="sm">
                            Mes anterior
                        </x-filament::button>
                        <x-filament::button wire:click="setComparador('anio_anterior')"
                            :color="$comparador === 'anio_anterior' ? 'danger' : 'gray'"
                            :outlined="$comparador !== 'anio_anterior'" size="sm">
                            Año anterior
                        </x-filament::button>
                    </div>
                </div>
            </div>

            @livewire(\App\Filament\Widgets\ExecutiveSummaryStatsWidget::class, [
            'unidadNegocio' => $unidadNegocio,
            'anio' => $anio,
            'mes' => $mes,
            'comparador' => $comparador,
            'divisa' => $divisa,
            'tipoCambio' => $tipoCambio,
            ])
        </div>

        {{-- Sección colapsable Top Vendedores y Productos --}}
        <x-filament::section collapsible heading="Ver Top Vendedores y Productos de la Unidad Seleccionada">
            <div class="labet-tops-grid">
                @livewire(\App\Filament\Widgets\TopSellersVolumeWidget::class, [
                'unidadNegocio' => $unidadNegocio,
                'anio' => $anio,
                ])
                @livewire(\App\Filament\Widgets\TopProductsWidget::class, [
                'unidadNegocio' => $unidadNegocio,
                'anio' => $anio,
                ])
                @livewire(\App\Filament\Widgets\TopSellersAmountWidget::class, [
                'unidadNegocio' => $unidadNegocio,
                'anio' => $anio,
                'divisa' => $divisa,
                'tipoCambio' => $tipoCambio,
                ])
                @livewire(\App\Filament\Widgets\TopPresentationsWidget::class, [
                'unidadNegocio' => $unidadNegocio,
                'anio' => $anio,
                ])
            </div>
        </x-filament::section>

        {{-- Tabla inferior de Seguimiento de Partners --}}
        @livewire(\App\Filament\Widgets\CustomerDelayTableWidget::class, [
        'unidadNegocio' => $unidadNegocio,
        'anio' => $anio,
        ])
    </div>
</x-filament-panels::page>
