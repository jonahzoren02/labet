<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Services\DashboardService;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Livewire\Attributes\On;

class AnnualSummaryStatsWidget extends StatsOverviewWidget
{
    public string $unidadNegocio = 'Consolidado';

    public int $anio;

    protected int | string | array $columnSpan = 'full';

    protected static bool $isDiscovered = false;

    protected ?string $pollingInterval = null;

    public function mount(): void
    {
        $this->anio ??= (int) now()->year;
    }

    #[On('dashboard-filters-updated')]
    public function updateFilters(string $unidadNegocio, int $anio): void
    {
        $this->unidadNegocio = $unidadNegocio;
        $this->anio = $anio;
    }

    protected function getColumns(): int
    {
        return 2;
    }

    protected function getStats(): array
    {
        $summary = app(DashboardService::class)->getAnnualSummary($this->anio, $this->unidadNegocio);

        return [
            $this->makeComparisonStat(
                label: 'Venta anual',
                value: 'S/ ' . number_format((float) $summary['venta']['value'], 0, '.', ','),
                diff: (float) $summary['venta']['diff'],
                prefix: 'S/ ',
                decimals: 0,
                suffix: ' vs. año anterior',
            ),
            $this->makeComparisonStat(
                label: 'Volumen anual',
                value: number_format((float) $summary['volumen']['value'], 0, '.', ',') . ' Und',
                diff: (float) $summary['volumen']['diff'],
                prefix: '',
                decimals: 0,
                suffix: ' vs. año anterior',
            ),
            $this->makeComparisonStat(
                label: 'Cantidad de Partner',
                value: number_format((int) $summary['partners']['value'], 0, '.', ','),
                diff: (float) $summary['partners']['diff'],
                prefix: '',
                decimals: 0,
                suffix: ' vs. año anterior',
            ),
            $this->makeComparisonStat(
                label: 'Cantidad de ventas',
                value: number_format((int) $summary['ventas_count']['value'], 0, '.', ','),
                diff: (float) $summary['ventas_count']['diff'],
                prefix: '',
                decimals: 0,
                suffix: ' vs. año anterior',
            ),
        ];
    }

    private function makeComparisonStat(
        string $label,
        string $value,
        float $diff,
        string $prefix,
        int $decimals,
        string $suffix,
    ): Stat {
        $isPositive = $diff >= 0;
        $formattedDiff = $prefix . number_format(abs($diff), $decimals, '.', ',');

        return Stat::make($label, $value)
            ->description(($isPositive ? '↑ ' : '↓ ') . $formattedDiff . $suffix)
            ->descriptionIcon($isPositive ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
            ->color($isPositive ? 'success' : 'danger');
    }
}
