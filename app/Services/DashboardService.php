<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Customer;
use App\Models\ProductSale;
use App\Models\Sale;
use App\Models\Seller;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Obtiene las unidades de negocio disponibles desde sellers.linea.
     *
     * @return array<int, string>
     */
    public function getBusinessUnits(): array
    {
        $units = Seller::query()
            ->whereNotNull('linea')
            ->where('linea', '!=', '')
            ->where('linea', '!=', 'SIN LINEA')
            ->distinct()
            ->orderBy('linea')
            ->pluck('linea')
            ->toArray();

        return array_values(array_unique(array_merge(['Consolidado'], $units)));

    }

    /**
     * Obtiene los años con ventas registradas.
     *
     * @return array<int, int>
     */
    public function getAvailableYears(): array
    {
        $years = Sale::query()
            ->whereNotNull('fecha')
            ->selectRaw('YEAR(fecha) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->map(fn ($y) => (int) $y)
            ->toArray();

        if (empty($years)) {
            return [(int) now()->year];
        }

        return $years;
    }

    /**
     * Aplica filtro de unidad de negocio a una consulta de Sale.
     */
    public function applyBusinessUnitToSales(Builder $query, string $unit): Builder
    {
        if ($unit === 'Consolidado' || $unit === '') {
            return $query;
        }

        return $query->whereHas('seller', fn (Builder $q) => $q->where('linea', $unit));
    }

    /**
     * Resumen anual: venta, volumen, partners y cantidad de ventas vs año anterior.
     *
     * @return array<string, array{value: float|int, diff: float|int}>
     */
    public function getAnnualSummary(int $year, string $unit): array
    {
        $current = $this->getPeriodMetrics($year, null, $unit);
        $previous = $this->getPeriodMetrics($year - 1, null, $unit);

        return [
            'venta' => [
                'value' => $current['venta'],
                'diff' => $current['venta'] - $previous['venta'],
            ],
            'volumen' => [
                'value' => $current['volumen'],
                'diff' => $current['volumen'] - $previous['volumen'],
            ],
            'partners' => [
                'value' => $current['partners'],
                'diff' => $current['partners'] - $previous['partners'],
            ],
            'ventas_count' => [
                'value' => $current['ventas_count'],
                'diff' => $current['ventas_count'] - $previous['ventas_count'],
            ],
        ];
    }

    /**
     * Datos mensuales (1..12) para el gráfico anual por Venta o Volumen.
     *
     * @return array<int, float>
     */
    public function getMonthlyChartData(int $year, string $unit, string $metric = 'ventas'): array
    {
        $months = array_fill(1, 12, 0.0);

        if ($metric === 'volumen') {
            $rows = ProductSale::query()
                ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
                ->join('sellers', 'sales.seller_id', '=', 'sellers.id')
                ->whereYear('sales.fecha', $year)
                ->when($unit !== 'Consolidado' && $unit !== '', fn ($q) => $q->where('sellers.linea', $unit))
                ->selectRaw('MONTH(sales.fecha) as month, SUM(product_sales.cantidad) as total')
                ->groupBy('month')
                ->pluck('total', 'month');
        } else {
            $rows = Sale::query()
                ->join('sellers', 'sales.seller_id', '=', 'sellers.id')
                ->whereYear('sales.fecha', $year)
                ->when($unit !== 'Consolidado' && $unit !== '', fn ($q) => $q->where('sellers.linea', $unit))
                ->selectRaw('MONTH(sales.fecha) as month, SUM(sales.total) as total')
                ->groupBy('month')
                ->pluck('total', 'month');
        }

        foreach ($rows as $month => $total) {
            $months[(int) $month] = (float) $total;
        }

        return array_values($months);
    }

    /**
     * Resumen ejecutivo mensual + vendedor top + producto top.
     *
     * @return array<string, mixed>
     */
    public function getExecutiveSummary(int $year, int $month, string $unit, string $comparator = 'mes_anterior'): array
    {
        $current = $this->getPeriodMetrics($year, $month, $unit);

        if ($comparator === 'anio_anterior') {
            $prevYear = $year - 1;
            $prevMonth = $month;
        } else {
            $date = Carbon::create($year, $month, 1)->subMonth();
            $prevYear = $date->year;
            $prevMonth = $date->month;
        }

        $previous = $this->getPeriodMetrics($prevYear, $prevMonth, $unit);

        $topSeller = Sale::query()
            ->join('sellers', 'sales.seller_id', '=', 'sellers.id')
            ->whereYear('sales.fecha', $year)
            ->whereMonth('sales.fecha', $month)
            ->when($unit !== 'Consolidado' && $unit !== '', fn ($q) => $q->where('sellers.linea', $unit))
            ->selectRaw('sellers.nombre, SUM(sales.total) as total_venta')
            ->groupBy('sellers.id', 'sellers.nombre')
            ->orderByDesc('total_venta')
            ->first();

        $topProduct = ProductSale::query()
            ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
            ->join('sellers', 'sales.seller_id', '=', 'sellers.id')
            ->join('products', 'product_sales.product_id', '=', 'products.id')
            ->whereYear('sales.fecha', $year)
            ->whereMonth('sales.fecha', $month)
            ->when($unit !== 'Consolidado' && $unit !== '', fn ($q) => $q->where('sellers.linea', $unit))
            ->selectRaw('products.detalle, SUM(product_sales.cantidad) as total_cantidad')
            ->groupBy('products.id', 'products.detalle')
            ->orderByDesc('total_cantidad')
            ->first();

        return [
            'venta' => [
                'value' => $current['venta'],
                'diff' => $current['venta'] - $previous['venta'],
            ],
            'volumen' => [
                'value' => $current['volumen'],
                'diff' => $current['volumen'] - $previous['volumen'],
            ],
            'top_seller' => [
                'name' => $topSeller->nombre ?? 'Sin datos',
                'value' => (float) ($topSeller->total_venta ?? 0),
            ],
            'top_product' => [
                'name' => $topProduct->detalle ?? 'Sin datos',
                'value' => (float) ($topProduct->total_cantidad ?? 0),
            ],
        ];
    }

    /**
     * Métricas agregadas para un año (y mes opcional).
     *
     * @return array{venta: float, volumen: float, partners: int, ventas_count: int}
     */
    private function getPeriodMetrics(int $year, ?int $month, string $unit): array
    {
        $salesQuery = Sale::query()
            ->whereYear('fecha', $year)
            ->when($month !== null, fn ($q) => $q->whereMonth('fecha', $month));

        $this->applyBusinessUnitToSales($salesQuery, $unit);

        $venta = (float) (clone $salesQuery)->sum('total');
        $partners = (int) (clone $salesQuery)->distinct('customer_id')->count('customer_id');
        $ventasCount = (int) (clone $salesQuery)->count('id');

        $volumen = (float) ProductSale::query()
            ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
            ->join('sellers', 'sales.seller_id', '=', 'sellers.id')
            ->whereYear('sales.fecha', $year)
            ->when($month !== null, fn ($q) => $q->whereMonth('sales.fecha', $month))
            ->when($unit !== 'Consolidado' && $unit !== '', fn ($q) => $q->where('sellers.linea', $unit))
            ->sum('product_sales.cantidad');

        return [
            'venta' => $venta,
            'volumen' => $volumen,
            'partners' => $partners,
            'ventas_count' => $ventasCount,
        ];
    }
}
