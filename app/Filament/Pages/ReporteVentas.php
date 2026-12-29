<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\Customer;
use App\Models\Family;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Seller;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class ReporteVentas extends Page
{
    protected string $view = 'filament.pages.reporte-ventas';

    protected static ?string $navigationLabel = 'Reporte de Ventas';

    protected static ?string $title = 'Reporte Analítico de Ventas';

    protected static string|UnitEnum|null $navigationGroup = 'Ventas';

    protected static ?int $navigationSort = 5;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;

    public ?int $anio = null;

    /** @var array<int, int|string> */
    public array $meses_seleccionados = [];

    public ?string $fecha_desde = null;

    public ?string $fecha_hasta = null;

    public string $linea = 'todas';

    /** @var array<int, int|string> */
    public array $vendedores_ids = [];

    /** @var array<int, int|string> */
    public array $familias_ids = [];

    /** @var array<int, int|string> */
    public array $productos_ids = [];

    /** @var array<int, int|string> */
    public array $clientes_ids = [];

    public string $pais = 'todos';

    public string $zona = 'todas';

    public string $estado = 'todos';

    public string $estado_pago = 'todos';

    public string $condicion = 'todas';

    public string $divisa = 'todas';

    public float $tipo_cambio = 3.75;

    public string $agrupar_por = 'producto';

    public string $ordenar_por = 'cantidad';

    public string $top_n = '10';

    public string $tipo_grafico = 'bar';

    public static function canAccess(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user !== null && $user->hasRole('admin');
    }

    public function mount(): void
    {
        $this->anio = (int) date('Y');
    }

    public function updatedLinea(): void
    {
        if ($this->linea === 'todas' || empty($this->vendedores_ids)) {
            return;
        }

        $permitidos = Seller::where('linea', $this->linea)->pluck('id')->all();
        $this->vendedores_ids = array_values(array_filter(
            $this->vendedores_ids,
            fn ($id) => in_array((int) $id, $permitidos, true)
        ));
    }

    public function updatedTipoCambio(): void
    {
        $this->tipo_cambio = max(0.01, (float) $this->tipo_cambio);
    }

    public function limpiarFiltros(): void
    {
        $this->anio = (int) date('Y');
        $this->meses_seleccionados = [];
        $this->fecha_desde = null;
        $this->fecha_hasta = null;
        $this->linea = 'todas';
        $this->vendedores_ids = [];
        $this->familias_ids = [];
        $this->productos_ids = [];
        $this->clientes_ids = [];
        $this->pais = 'todos';
        $this->zona = 'todas';
        $this->estado = 'todos';
        $this->estado_pago = 'todos';
        $this->condicion = 'todas';
        $this->divisa = 'todas';
        $this->agrupar_por = 'producto';
        $this->ordenar_por = 'cantidad';
        $this->top_n = '10';
    }

    public function filtrosForm(Schema $schema): Schema
    {
        return $schema
            ->columns(4)
            ->components([
                Select::make('vendedores_ids')
                    ->label('Vendedores')
                    ->placeholder('Todos')
                    ->multiple()
                    ->searchable()
                    ->live()
                    ->options(fn (): array => Seller::query()
                        ->when($this->linea !== 'todas', fn ($q) => $q->where('linea', $this->linea))
                        ->orderBy('nombre')
                        ->get()
                        ->mapWithKeys(fn (Seller $s): array => [$s->id => "{$s->nombre} ({$s->linea})"])
                        ->toArray()),

                Select::make('familias_ids')
                    ->label('Familias de Producto')
                    ->placeholder('Todas')
                    ->multiple()
                    ->searchable()
                    ->live()
                    ->options(fn (): array => Family::orderBy('detalle')->pluck('detalle', 'id')->toArray()),

                Select::make('productos_ids')
                    ->label('Productos')
                    ->placeholder('Todos')
                    ->multiple()
                    ->searchable()
                    ->live()
                    ->options(fn (): array => Product::query()
                        ->orderBy('detalle')
                        ->limit(100)
                        ->get()
                        ->mapWithKeys(fn (Product $p): array => [$p->id => "[{$p->codigo}] {$p->detalle}"])
                        ->toArray())
                    ->getSearchResultsUsing(fn (string $search): array => Product::query()
                        ->where('codigo', 'like', "%{$search}%")
                        ->orWhere('detalle', 'like', "%{$search}%")
                        ->orderBy('detalle')
                        ->limit(50)
                        ->get()
                        ->mapWithKeys(fn (Product $p): array => [$p->id => "[{$p->codigo}] {$p->detalle}"])
                        ->toArray()),

                Select::make('clientes_ids')
                    ->label('Clientes')
                    ->placeholder('Todos')
                    ->multiple()
                    ->searchable()
                    ->live()
                    ->options(fn (): array => Customer::query()
                        ->orderBy('razon_social')
                        ->limit(100)
                        ->pluck('razon_social', 'id')
                        ->toArray())
                    ->getSearchResultsUsing(fn (string $search): array => Customer::query()
                        ->where('razon_social', 'like', "%{$search}%")
                        ->orWhere('ruc', 'like', "%{$search}%")
                        ->orderBy('razon_social')
                        ->limit(50)
                        ->pluck('razon_social', 'id')
                        ->toArray()),
            ]);
    }

    public function getMesesProperty(): array
    {
        return [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Setiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre',
        ];
    }

    public function getAniosProperty(): array
    {
        $rawYear = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y', fecha)"
            : 'YEAR(fecha)';

        $anios = Sale::selectRaw("{$rawYear} as anio")
            ->whereNotNull('fecha')
            ->distinct()
            ->pluck('anio')
            ->map(fn ($a) => (int) $a)
            ->filter(fn ($a) => $a > 0)
            ->toArray();

        $anioActual = (int) date('Y');
        $anios = array_unique(array_merge($anios, [$anioActual]));
        rsort($anios);

        return $anios;
    }

    public function getLineasProperty(): array
    {
        return Seller::query()
            ->whereNotNull('linea')
            ->where('linea', '!=', '')
            ->distinct()
            ->orderBy('linea')
            ->pluck('linea')
            ->toArray();
    }

    public function getPaisesProperty(): array
    {
        return Customer::query()
            ->whereNotNull('pais')
            ->where('pais', '!=', '')
            ->distinct()
            ->orderBy('pais')
            ->pluck('pais')
            ->toArray();
    }

    public function getZonasProperty(): array
    {
        return Customer::query()
            ->whereNotNull('zona')
            ->where('zona', '!=', '')
            ->distinct()
            ->orderBy('zona')
            ->pluck('zona')
            ->toArray();
    }

    public function getEstadosProperty(): array
    {
        return Sale::query()
            ->whereNotNull('estado')
            ->where('estado', '!=', '')
            ->distinct()
            ->orderBy('estado')
            ->pluck('estado')
            ->toArray();
    }

    public function getEstadosPagoProperty(): array
    {
        return Sale::query()
            ->whereNotNull('estado_pago')
            ->where('estado_pago', '!=', '')
            ->distinct()
            ->orderBy('estado_pago')
            ->pluck('estado_pago')
            ->toArray();
    }

    public function getCondicionesProperty(): array
    {
        return Sale::query()
            ->whereNotNull('condicion')
            ->where('condicion', '!=', '')
            ->distinct()
            ->orderBy('condicion')
            ->pluck('condicion')
            ->toArray();
    }

    /**
     * @return array{
     *     filas: array<int, array<string, mixed>>,
     *     resumen: array<string, float|int>
     * }
     */
    public function getResultadosProperty(): array
    {
        $tc = max(0.01, (float) $this->tipo_cambio);
        $driver = DB::connection()->getDriverName();
        $rawYear = $driver === 'sqlite' ? "CAST(strftime('%Y', sales.fecha) AS INTEGER)" : 'YEAR(sales.fecha)';
        $rawMonth = $driver === 'sqlite' ? "CAST(strftime('%m', sales.fecha) AS INTEGER)" : 'MONTH(sales.fecha)';

        $baseQuery = DB::table('product_sales')
            ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
            ->join('products', 'product_sales.product_id', '=', 'products.id')
            ->leftJoin('families', 'products.family_id', '=', 'families.id')
            ->join('sellers', 'sales.seller_id', '=', 'sellers.id')
            ->join('customers', 'sales.customer_id', '=', 'customers.id')
            ->when($this->anio && ! $this->fecha_desde && ! $this->fecha_hasta, fn ($q) => $q->whereRaw("{$rawYear} = ?", [$this->anio]))
            ->when(! empty($this->meses_seleccionados) && ! $this->fecha_desde && ! $this->fecha_hasta, function ($q) use ($rawMonth): void {
                $meses = array_values(array_filter(array_map('intval', $this->meses_seleccionados)));
                if (! empty($meses)) {
                    $placeholders = implode(',', array_fill(0, count($meses), '?'));
                    $q->whereRaw("{$rawMonth} IN ({$placeholders})", $meses);
                }
            })
            ->when($this->fecha_desde, fn ($q) => $q->whereDate('sales.fecha', '>=', $this->fecha_desde))
            ->when($this->fecha_hasta, fn ($q) => $q->whereDate('sales.fecha', '<=', $this->fecha_hasta))
            ->when($this->linea !== 'todas', fn ($q) => $q->where('sellers.linea', $this->linea))
            ->when(! empty($this->vendedores_ids), fn ($q) => $q->whereIn('sales.seller_id', array_map('intval', $this->vendedores_ids)))
            ->when(! empty($this->familias_ids), fn ($q) => $q->whereIn('products.family_id', array_map('intval', $this->familias_ids)))
            ->when(! empty($this->productos_ids), fn ($q) => $q->whereIn('product_sales.product_id', array_map('intval', $this->productos_ids)))
            ->when(! empty($this->clientes_ids), fn ($q) => $q->whereIn('sales.customer_id', array_map('intval', $this->clientes_ids)))
            ->when($this->pais !== 'todos', fn ($q) => $q->where('customers.pais', $this->pais))
            ->when($this->zona !== 'todas', fn ($q) => $q->where('customers.zona', $this->zona))
            ->when($this->estado !== 'todos', fn ($q) => $q->where('sales.estado', $this->estado))
            ->when($this->estado_pago !== 'todos', fn ($q) => $q->where('sales.estado_pago', $this->estado_pago))
            ->when($this->condicion !== 'todas', fn ($q) => $q->where('sales.condicion', $this->condicion))
            ->when($this->divisa !== 'todas', function ($q): void {
                if ($this->divisa === 'USD') {
                    $q->whereRaw("UPPER(COALESCE(sales.divisa, 'PEN')) = 'USD'");
                } else {
                    $q->whereRaw("UPPER(COALESCE(sales.divisa, 'PEN')) != 'USD'");
                }
            });

        $totalesRaw = (clone $baseQuery)
            ->selectRaw("
                COUNT(DISTINCT sales.id) as total_ventas,
                COALESCE(SUM(product_sales.cantidad), 0) as total_cantidad,
                COALESCE(SUM(CASE WHEN UPPER(COALESCE(sales.divisa, 'PEN')) != 'USD' THEN product_sales.total ELSE 0 END), 0) as total_pen,
                COALESCE(SUM(CASE WHEN UPPER(COALESCE(sales.divisa, 'PEN')) = 'USD' THEN product_sales.total ELSE 0 END), 0) as total_usd
            ")
            ->first();

        $totalPen = (float) ($totalesRaw->total_pen ?? 0);
        $totalUsd = (float) ($totalesRaw->total_usd ?? 0);
        $totalUsdEnPen = $totalUsd * $tc;

        $resumen = [
            'total_ventas' => (int) ($totalesRaw->total_ventas ?? 0),
            'total_cantidad' => (float) ($totalesRaw->total_cantidad ?? 0),
            'total_pen' => $totalPen,
            'total_usd' => $totalUsd,
            'total_usd_en_pen' => $totalUsdEnPen,
            'total_general_pen' => $totalPen + $totalUsdEnPen,
        ];

        $selectComun = "
            COUNT(DISTINCT sales.id) as ventas_count,
            COALESCE(SUM(product_sales.cantidad), 0) as cantidad,
            COALESCE(SUM(CASE WHEN UPPER(COALESCE(sales.divisa, 'PEN')) != 'USD' THEN product_sales.total ELSE 0 END), 0) as monto_pen,
            COALESCE(SUM(CASE WHEN UPPER(COALESCE(sales.divisa, 'PEN')) = 'USD' THEN product_sales.total ELSE 0 END), 0) as monto_usd
        ";

        $queryAgrupada = match ($this->agrupar_por) {
            'vendedor' => (clone $baseQuery)
                ->selectRaw("sellers.id as clave, sellers.nombre as etiqueta, COALESCE(sellers.linea, '') as subetiqueta, {$selectComun}")
                ->groupBy('sellers.id', 'sellers.nombre', 'sellers.linea'),
            'cliente' => (clone $baseQuery)
                ->selectRaw("customers.id as clave, customers.razon_social as etiqueta, COALESCE(customers.pais, '') as subetiqueta, {$selectComun}")
                ->groupBy('customers.id', 'customers.razon_social', 'customers.pais'),
            'familia' => (clone $baseQuery)
                ->selectRaw("COALESCE(families.id, 0) as clave, COALESCE(families.detalle, 'Sin familia') as etiqueta, '' as subetiqueta, {$selectComun}")
                ->groupBy('families.id', 'families.detalle'),
            'mes' => (clone $baseQuery)
                ->whereNotNull('sales.fecha')
                ->selectRaw("{$rawMonth} as clave, {$rawMonth} as etiqueta, '' as subetiqueta, {$selectComun}")
                ->groupByRaw($rawMonth),
            default => (clone $baseQuery)
                ->selectRaw("products.id as clave, CONCAT('[', products.codigo, '] ', products.detalle) as etiqueta, CONCAT(products.umd, ' · ', COALESCE(families.detalle, 'Sin familia')) as subetiqueta, {$selectComun}")
                ->groupBy('products.id', 'products.codigo', 'products.detalle', 'products.umd', 'families.detalle'),
        };

        if ($driver === 'sqlite' && $this->agrupar_por === 'producto') {
            $queryAgrupada = (clone $baseQuery)
                ->selectRaw("products.id as clave, ('[' || products.codigo || '] ' || products.detalle) as etiqueta, (products.umd || ' · ' || COALESCE(families.detalle, 'Sin familia')) as subetiqueta, {$selectComun}")
                ->groupBy('products.id', 'products.codigo', 'products.detalle', 'products.umd', 'families.detalle');
        }

        $mesesNombres = $this->meses;
        $filas = $queryAgrupada->get()->map(function ($row) use ($tc, $mesesNombres): array {
            $pen = (float) $row->monto_pen;
            $usd = (float) $row->monto_usd;
            $usdEnPen = $usd * $tc;
            $etiqueta = $this->agrupar_por === 'mes'
                ? ($mesesNombres[(int) $row->etiqueta] ?? (string) $row->etiqueta)
                : (string) $row->etiqueta;

            return [
                'clave' => (int) $row->clave,
                'etiqueta' => $etiqueta,
                'subetiqueta' => (string) ($row->subetiqueta ?? ''),
                'ventas_count' => (int) $row->ventas_count,
                'cantidad' => (float) $row->cantidad,
                'monto_pen' => $pen,
                'monto_usd' => $usd,
                'monto_usd_en_pen' => $usdEnPen,
                'monto_total_pen' => $pen + $usdEnPen,
            ];
        });

        if ($this->agrupar_por === 'mes' && $this->top_n === 'todos') {
            $filas = $filas->sortBy('clave');
        } else {
            $campoOrden = $this->ordenar_por === 'cantidad' ? 'cantidad' : 'monto_total_pen';
            $filas = $filas->sortByDesc($campoOrden);
        }

        if ($this->top_n !== 'todos') {
            $filas = $filas->take(max(1, (int) $this->top_n));
        }

        $filasArray = $filas->values()->all();
        if (! empty($filasArray)) {
            $claves = array_column($filasArray, 'clave');
            $fechasPorGrupo = $this->obtenerFechasPorGrupo($baseQuery, $claves, $rawMonth);
            $detallesPorGrupo = $this->agrupar_por !== 'producto'
                ? $this->obtenerProductosPorGrupo($baseQuery, $claves, $tc, $rawMonth)
                : [];

            foreach ($filasArray as $i => $fila) {
                $clave = $fila['clave'];
                $filasArray[$i]['fechas_venta'] = $fechasPorGrupo[$clave] ?? [];
                if ($this->agrupar_por !== 'producto') {
                    $filasArray[$i]['productos_detalle'] = $detallesPorGrupo[$clave] ?? [];
                }
            }
        }

        return [
            'filas' => $filasArray,
            'resumen' => $resumen,
        ];
    }

    /**
     * @param  \Illuminate\Database\Query\Builder  $baseQuery
     * @param  array<int, int>  $claves
     * @return array<int, array<int, string>>
     */
    private function obtenerFechasPorGrupo($baseQuery, array $claves, string $rawMonth): array
    {
        if (empty($claves)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($claves), '?'));
        $grupoExpr = match ($this->agrupar_por) {
            'vendedor' => 'sellers.id',
            'cliente' => 'customers.id',
            'familia' => 'COALESCE(families.id, 0)',
            'mes' => $rawMonth,
            default => 'products.id',
        };

        return (clone $baseQuery)
            ->whereNotNull('sales.fecha')
            ->whereRaw("{$grupoExpr} IN ({$placeholders})", $claves)
            ->selectRaw("DISTINCT {$grupoExpr} as grupo_clave, DATE(sales.fecha) as fecha")
            ->orderBy('fecha')
            ->get()
            ->groupBy('grupo_clave')
            ->map(fn ($items): array => $items
                ->pluck('fecha')
                ->filter()
                ->unique()
                ->map(fn ($f): string => date('d/m/Y', strtotime((string) $f)))
                ->values()
                ->all())
            ->all();
    }

    /**
     * @param  \Illuminate\Database\Query\Builder  $baseQuery
     * @param  array<int, int>  $claves
     * @return array<int, array<int, array<string, mixed>>>
     */
    private function obtenerProductosPorGrupo($baseQuery, array $claves, float $tc, string $rawMonth): array
    {
        if (empty($claves)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($claves), '?'));
        $grupoExpr = match ($this->agrupar_por) {
            'vendedor' => 'sellers.id',
            'cliente' => 'customers.id',
            'familia' => 'COALESCE(families.id, 0)',
            'mes' => $rawMonth,
            default => null,
        };

        if ($grupoExpr === null) {
            return [];
        }

        $query = (clone $baseQuery)
            ->when($this->agrupar_por === 'mes', fn ($q) => $q->whereNotNull('sales.fecha'))
            ->whereRaw("{$grupoExpr} IN ({$placeholders})", $claves)
            ->selectRaw("
                {$grupoExpr} as grupo_clave,
                products.id as product_id,
                products.codigo,
                products.detalle,
                products.umd,
                COUNT(DISTINCT sales.id) as veces,
                COALESCE(SUM(product_sales.cantidad), 0) as cantidad,
                COALESCE(SUM(CASE WHEN UPPER(COALESCE(sales.divisa, 'PEN')) != 'USD' THEN product_sales.total ELSE 0 END), 0) as monto_pen,
                COALESCE(SUM(CASE WHEN UPPER(COALESCE(sales.divisa, 'PEN')) = 'USD' THEN product_sales.total ELSE 0 END), 0) as monto_usd
            ")
            ->groupByRaw("{$grupoExpr}, products.id, products.codigo, products.detalle, products.umd");

        $campoOrden = $this->ordenar_por === 'cantidad' ? 'cantidad' : 'monto_total_pen';

        $fechasPorProducto = (clone $baseQuery)
            ->whereNotNull('sales.fecha')
            ->whereRaw("{$grupoExpr} IN ({$placeholders})", $claves)
            ->selectRaw("DISTINCT {$grupoExpr} as grupo_clave, products.id as product_id, DATE(sales.fecha) as fecha")
            ->orderBy('fecha')
            ->get()
            ->groupBy(fn ($row): string => "{$row->grupo_clave}|{$row->product_id}")
            ->map(fn ($items): array => $items
                ->pluck('fecha')
                ->filter()
                ->unique()
                ->map(fn ($f): string => date('d/m/Y', strtotime((string) $f)))
                ->values()
                ->all())
            ->all();

        return $query->get()
            ->groupBy('grupo_clave')
            ->map(function ($items, $grupoClave) use ($tc, $campoOrden, $fechasPorProducto): array {
                return $items->map(function ($row) use ($tc, $grupoClave, $fechasPorProducto): array {
                    $pen = (float) $row->monto_pen;
                    $usd = (float) $row->monto_usd;

                    return [
                        'producto' => "[{$row->codigo}] {$row->detalle}",
                        'umd' => (string) $row->umd,
                        'veces' => (int) $row->veces,
                        'cantidad' => (float) $row->cantidad,
                        'monto_total_pen' => $pen + ($usd * $tc),
                        'fechas_venta' => $fechasPorProducto["{$grupoClave}|{$row->product_id}"] ?? [],
                    ];
                })->sortByDesc($campoOrden)->values()->all();
            })
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function getDatosGraficoProperty(): array
    {
        $filas = $this->resultados['filas'];
        $usaCantidad = $this->ordenar_por === 'cantidad';

        return [
            'tipo' => $this->tipo_grafico,
            'titulo' => $this->tituloAgrupacion(),
            'metricaLabel' => $usaCantidad ? 'Cantidad Vendida' : 'Total Consolidado (S/)',
            'labels' => array_map(fn ($f) => $f['etiqueta'], $filas),
            'values' => array_map(fn ($f) => round($usaCantidad ? $f['cantidad'] : $f['monto_total_pen'], 2), $filas),
        ];
    }

    public function descargarExcel(): ?StreamedResponse
    {
        if (! self::canAccess()) {
            return null;
        }

        $resultados = $this->resultados;
        $filename = 'reporte_ventas_' . date('Ymd_His') . '.xls';

        $html = view('filament.pages.reporte-ventas-export', [
            'tituloAgrupacion' => $this->tituloAgrupacion(),
            'mostrarProductosDetalle' => $this->agrupar_por !== 'producto',
            'descripcionFiltros' => $this->descripcionFiltros(),
            'tipoCambio' => max(0.01, (float) $this->tipo_cambio),
            'filas' => $resultados['filas'],
            'resumen' => $resultados['resumen'],
            'esExcel' => true,
        ])->render();

        return response()->streamDownload(function () use ($html): void {
            echo "\xEF\xBB\xBF" . $html;
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    public function descargarPdf(): ?StreamedResponse
    {
        if (! self::canAccess()) {
            return null;
        }

        $resultados = $this->resultados;

        $html = view('filament.pages.reporte-ventas-export', [
            'tituloAgrupacion' => $this->tituloAgrupacion(),
            'mostrarProductosDetalle' => $this->agrupar_por !== 'producto',
            'descripcionFiltros' => $this->descripcionFiltros(),
            'tipoCambio' => max(0.01, (float) $this->tipo_cambio),
            'filas' => $resultados['filas'],
            'resumen' => $resultados['resumen'],
            'esExcel' => false,
        ])->render();

        $pdfFacade = 'Barryvdh\\DomPDF\\Facade\\Pdf';
        if (class_exists($pdfFacade)) {
            return response()->streamDownload(function () use ($pdfFacade, $html): void {
                echo $pdfFacade::loadHTML($html)->setPaper('a4', 'landscape')->output();
            }, 'reporte_ventas_' . date('Ymd_His') . '.pdf', [
                'Content-Type' => 'application/pdf',
            ]);
        }

        $this->dispatch('imprimir-reporte-ventas', html: $html);

        return null;
    }

    private function tituloAgrupacion(): string
    {
        return match ($this->agrupar_por) {
            'vendedor' => 'Vendedor',
            'cliente' => 'Cliente',
            'familia' => 'Familia',
            'mes' => 'Mes',
            default => 'Producto',
        };
    }

    private function descripcionFiltros(): string
    {
        $partes = [];
        if ($this->fecha_desde || $this->fecha_hasta) {
            $partes[] = 'Fechas: ' . ($this->fecha_desde ?: 'Inicio') . ' a ' . ($this->fecha_hasta ?: 'Hoy');
        } else {
            $partes[] = 'Año: ' . ($this->anio ?: 'Todos');
            if (! empty($this->meses_seleccionados)) {
                $nombres = array_map(fn ($m) => $this->meses[(int) $m] ?? $m, $this->meses_seleccionados);
                $partes[] = 'Meses: ' . implode(', ', $nombres);
            }
        }
        if ($this->linea !== 'todas') {
            $partes[] = "Línea: {$this->linea}";
        }
        if (! empty($this->vendedores_ids)) {
            $partes[] = 'Vendedores: ' . count($this->vendedores_ids) . ' sel.';
        }
        if ($this->pais !== 'todos') {
            $partes[] = "País: {$this->pais}";
        }
        if ($this->zona !== 'todas') {
            $partes[] = "Zona: {$this->zona}";
        }
        if ($this->estado !== 'todos') {
            $partes[] = "Estado: {$this->estado}";
        }
        if ($this->estado_pago !== 'todos') {
            $partes[] = "Pago: {$this->estado_pago}";
        }
        if ($this->condicion !== 'todas') {
            $partes[] = "Condición: {$this->condicion}";
        }
        if ($this->divisa !== 'todas') {
            $partes[] = "Divisa: {$this->divisa}";
        }
        $partes[] = 'Límite: ' . ($this->top_n === 'todos' ? 'Todos' : "Top {$this->top_n}");

        return implode(' | ', $partes);
    }
}
