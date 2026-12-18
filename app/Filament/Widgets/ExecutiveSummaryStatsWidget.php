<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Services\DashboardService;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Livewire\Attributes\On;

class ExecutiveSummaryStatsWidget extends StatsOverviewWidget
{
    public string $unidadNegocio = 'Consolidado';

    public int $anio;

    public int $mes;

    public string $comparador = 'mes_anterior';

    public string $divisa = 'Consolidado';

    public float $tipoCambio = 3.75;

    protected int | string | array $columnSpan = 'full';

    protected static bool $isDiscovered = false;

    protected ?string $pollingInterval = null;

    public function mount(): void
    {
        $this->anio ??= (int) now()->year;
        $this->mes ??= (int) now()->month;
    }

    #[On('executive-filters-updated')]
    public function updateFilters(
        string $unidadNegocio,
        int $anio,
        int $mes,
        string $comparador,
        string $divisa = 'Consolidado',
        float $tipoCambio = 3.75,
    ): void {
        $this->unidadNegocio = $unidadNegocio;
        $this->anio = $anio;
        $this->mes = $mes;
        $this->comparador = $comparador;
        $this->divisa = $divisa;
        $this->tipoCambio = $tipoCambio;
    }

    protected function getColumns(): int
    {
        return 2;
    }

    protected function getStats(): array
    {
        $service = app(DashboardService::class);
        $summary = $service->getExecutiveSummary(
            $this->anio,
            $this->mes,
            $this->unidadNegocio,
            $this->comparador,
            $this->divisa,
            $this->tipoCambio,
        );
        $symbol = $service->getCurrencySymbol($this->divisa);

        $suffix = $this->comparador === 'anio_anterior' ? ' vs. año anterior' : ' vs. mes anterior';
        $ventaDiff = (float) $summary['venta']['diff'];
        $volDiff = (float) $summary['volumen']['diff'];

        return [
            Stat::make('Venta mensual', $symbol . number_format((float) $summary['venta']['value'], 0, '.', ','))
                ->description(($ventaDiff >= 0 ? '↑ ' : '↓ ') . $symbol . number_format(abs($ventaDiff), 0, '.', ',') . $suffix)
                ->descriptionIcon($ventaDiff >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($ventaDiff >= 0 ? 'success' : 'danger'),

            Stat::make('Volumen mensual', number_format((float) $summary['volumen']['value'], 0, '.', ',') . ' Und')
                ->description(($volDiff >= 0 ? '↑ ' : '↓ ') . number_format(abs($volDiff), 0, '.', ',') . $suffix)
                ->descriptionIcon($volDiff >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($volDiff >= 0 ? 'success' : 'danger'),

            Stat::make('Vendedor Top', $symbol . number_format((float) $summary['top_seller']['value'], 2, '.', ','))
                ->description((string) $summary['top_seller']['name'])
                ->color('warning'),

            Stat::make('Producto Top', number_format((float) $summary['top_product']['value'], 0, '.', ',') . ' Und')
                ->description((string) $summary['top_product']['name'])
                ->color('info'),
        ];
    }
}
