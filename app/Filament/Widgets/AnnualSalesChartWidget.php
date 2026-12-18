<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Services\DashboardService;
use Filament\Widgets\ChartWidget;
use Livewire\Attributes\On;

class AnnualSalesChartWidget extends ChartWidget
{
    public string $unidadNegocio = 'Consolidado';

    public int $anio;

    public string $divisa = 'Consolidado';

    public float $tipoCambio = 3.75;

    public ?string $filter = 'ventas';

    protected ?string $heading = 'Gráfico Anual por Venta o Volumen';

    protected int | string | array $columnSpan = 'full';

    protected ?string $maxHeight = '320px';

    protected static bool $isDiscovered = false;

    protected ?string $pollingInterval = null;

    public function mount(): void
    {
        $this->anio ??= (int) now()->year;
        parent::mount();
    }

    #[On('dashboard-filters-updated')]
    public function updateFilters(
        string $unidadNegocio,
        int $anio,
        string $divisa = 'Consolidado',
        float $tipoCambio = 3.75,
    ): void {
        $this->unidadNegocio = $unidadNegocio;
        $this->anio = $anio;
        $this->divisa = $divisa;
        $this->tipoCambio = $tipoCambio;
    }

    protected function getFilters(): ?array
    {
        return [
            'ventas' => 'Ventas',
            'volumen' => 'Volumen',
        ];
    }

    protected function getData(): array
    {
        $metric = $this->filter ?? 'ventas';
        $service = app(DashboardService::class);
        $data = $service->getMonthlyChartData($this->anio, $this->unidadNegocio, $metric, $this->divisa, $this->tipoCambio);
        $symbol = trim($service->getCurrencySymbol($this->divisa));

        return [
            'datasets' => [
                [
                    'label' => $metric === 'volumen' ? 'Volumen (Und)' : "Ventas ({$symbol})",
                    'data' => $data,
                    'backgroundColor' => [
                        '#2563eb', '#9333ea', '#f97316', '#10b981',
                        '#ef4444', '#eab308', '#ec4899', '#0284c7',
                        '#7c3aed', '#ea580c', '#14b8a6', '#6366f1',
                    ],
                    'borderRadius' => 6,
                ],
            ],
            'labels' => [
                'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
        ];
    }
}
