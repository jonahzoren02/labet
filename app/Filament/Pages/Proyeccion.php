<?php

namespace App\Filament\Pages;

use App\Models\Customer;
use App\Models\Projection;
use App\Models\Sale;
use App\Models\Seller;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class Proyeccion extends Page
{
    protected string $view = 'filament.pages.proyeccion';

    protected static ?string $navigationLabel = 'Proyección de Ventas';

    protected static ?string $title = 'Proyección Mensual de Ventas';

    protected static string|UnitEnum|null $navigationGroup = 'Ventas';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    public ?int $seller_id = null;

    public int $anio_origen = 2026;

    public int $mes_origen = 1;

    public ?int $customer_id = null;

    public float $porcentaje_general = 10.0;

    /**
     * Lista de productos cargados para el cliente y periodo seleccionados.
     *
     * @var array<int, array<string, mixed>>
     */
    public array $items = [];

    public function mount(): void
    {
        $user = Auth::user();

        // Si el usuario autenticado tiene un vendedor asignado, lo usamos
        if ($user && $user->seller_id) {
            $this->seller_id = $user->seller_id;
        } else {
            // Si es administrador o no tiene vendedor vinculado, tomar el primer vendedor disponible
            $this->seller_id = Seller::first()?->id;
        }

        $this->anio_origen = (int) date('Y');
        $this->mes_origen = (int) date('n');

        // Si el año actual no tiene ventas pero hay ventas en otro año, seleccionar el más reciente con ventas
        $ultimoAnioConVentas = Sale::where('seller_id', $this->seller_id)
            ->max('fecha');

        if ($ultimoAnioConVentas) {
            $fecha = strtotime($ultimoAnioConVentas);
            $this->anio_origen = (int) date('Y', $fecha);
            $this->mes_origen = (int) date('n', $fecha);
        }

        $this->autoseleccionarPrimerCliente();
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
            9 => 'Septiembre',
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
        if (! in_array($anioActual, $anios)) {
            $anios[] = $anioActual;
        }

        rsort($anios);

        return $anios;
    }

    public function getVendedorActualProperty(): ?Seller
    {
        if (! $this->seller_id) {
            return null;
        }

        return Seller::find($this->seller_id);
    }

    public function getClientesProperty(): Collection
    {
        if (! $this->seller_id) {
            return collect();
        }

        $estadoMes = $this->estadoProyeccionesMensual[$this->mes_origen] ?? [
            'con_ventas_ids' => [],
            'faltantes_ids' => [],
        ];

        $clientesConVentasIds = $estadoMes['con_ventas_ids'];
        $clientesFaltantesIds = $estadoMes['faltantes_ids'];

        return Customer::where(function ($query) use ($clientesConVentasIds) {
            $query->where('seller_id', $this->seller_id);
            if (! empty($clientesConVentasIds)) {
                $query->orWhereIn('id', $clientesConVentasIds);
            }
        })
            ->orderBy('razon_social')
            ->get()
            ->map(function ($cliente) use ($clientesConVentasIds, $clientesFaltantesIds) {
                $cliente->tiene_ventas = in_array($cliente->id, $clientesConVentasIds);
                $cliente->falta_proyectar = in_array($cliente->id, $clientesFaltantesIds);

                return $cliente;
            })
            ->sortByDesc('tiene_ventas');
    }

    public function getEstadoProyeccionesMensualProperty(): array
    {
        $estado = [];
        foreach ($this->meses as $num => $nombre) {
            $estado[$num] = [
                'mes' => $num,
                'nombre' => $nombre,
                'clientes_con_ventas' => 0,
                'clientes_proyectados' => 0,
                'clientes_faltantes' => 0,
                'con_ventas_ids' => [],
                'faltantes_ids' => [],
            ];
        }

        if (! $this->seller_id) {
            return $estado;
        }

        $rawMonth = DB::connection()->getDriverName() === 'sqlite'
            ? "CAST(strftime('%m', sales.fecha) AS INTEGER)"
            : 'MONTH(sales.fecha)';

        $ventasPorMes = DB::table('sales')
            ->join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
            ->where('sales.seller_id', $this->seller_id)
            ->whereYear('sales.fecha', $this->anio_origen)
            ->selectRaw("{$rawMonth} as mes, sales.customer_id, product_sales.product_id")
            ->distinct()
            ->get();

        $proyeccionesPorMes = Projection::where('seller_id', $this->seller_id)
            ->where('anio_destino', $this->anio_origen + 1)
            ->get(['mes_destino', 'customer_id', 'product_id']);

        $productosVendidos = [];
        foreach ($ventasPorMes as $fila) {
            $mes = (int) $fila->mes;
            $cId = (int) $fila->customer_id;
            $pId = (int) $fila->product_id;
            $productosVendidos[$mes][$cId][$pId] = true;
        }

        $productosProyectados = [];
        foreach ($proyeccionesPorMes as $proy) {
            $mes = (int) $proy->mes_destino;
            $cId = (int) $proy->customer_id;
            $pId = (int) $proy->product_id;
            $productosProyectados[$mes][$cId][$pId] = true;
        }

        foreach ($productosVendidos as $mes => $clientesProductos) {
            if (! isset($estado[$mes])) {
                continue;
            }

            $conVentasIds = array_keys($clientesProductos);
            $faltantesIds = [];
            $proyectados = 0;

            foreach ($clientesProductos as $cId => $productos) {
                $proyCliente = $productosProyectados[$mes][$cId] ?? [];
                $faltanProductos = array_diff_key($productos, $proyCliente);

                if (empty($faltanProductos)) {
                    $proyectados++;
                } else {
                    $faltantesIds[] = $cId;
                }
            }

            $estado[$mes]['clientes_con_ventas'] = count($conVentasIds);
            $estado[$mes]['clientes_proyectados'] = $proyectados;
            $estado[$mes]['clientes_faltantes'] = count($faltantesIds);
            $estado[$mes]['con_ventas_ids'] = $conVentasIds;
            $estado[$mes]['faltantes_ids'] = $faltantesIds;
        }

        return $estado;
    }

    public function getClientesFaltantesMesActualProperty(): Collection
    {
        return $this->clientes->where('falta_proyectar', true)->values();
    }

    public function getResumenAnualMetaProperty(): array
    {
        if (! $this->seller_id) {
            return [
                'total_historico' => 0.0,
                'total_proyectado' => 0.0,
                'meta_anual' => 0.0,
                'faltante_meta' => 0.0,
                'excedente_meta' => 0.0,
                'porcentaje_avance' => 0.0,
            ];
        }

        $totalHistorico = (float) DB::table('sales')
            ->join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
            ->where('sales.seller_id', $this->seller_id)
            ->whereYear('sales.fecha', $this->anio_origen)
            ->sum('product_sales.cantidad');

        $totalProyectado = (float) Projection::where('seller_id', $this->seller_id)
            ->where('anio_destino', $this->anio_origen + 1)
            ->sum('cantidad_proyectada');

        $metaAnual = (float) ($this->vendedorActual?->meta_anual ?? 0);

        return [
            'total_historico' => $totalHistorico,
            'total_proyectado' => $totalProyectado,
            'meta_anual' => $metaAnual,
            'faltante_meta' => max(0.0, $metaAnual - $totalProyectado),
            'excedente_meta' => max(0.0, $totalProyectado - $metaAnual),
            'porcentaje_avance' => $metaAnual > 0 ? round(($totalProyectado / $metaAnual) * 100, 1) : 0.0,
        ];
    }

    public function seleccionarMes(int $mes): void
    {
        if (! isset($this->meses[$mes])) {
            return;
        }

        $this->mes_origen = $mes;
        $this->autoseleccionarPrimerCliente();
    }

    public function seleccionarCliente(int $customerId): void
    {
        $this->customer_id = $customerId;
        $this->cargarProductosCliente();
    }

    public function updatedSellerId(): void
    {
        $this->customer_id = null;
        $this->autoseleccionarPrimerCliente();
    }

    public function updatedAnioOrigen(): void
    {
        $this->autoseleccionarPrimerCliente();
    }

    public function updatedMesOrigen(): void
    {
        $this->autoseleccionarPrimerCliente();
    }

    public function updatedCustomerId(): void
    {
        $this->cargarProductosCliente();
    }

    public function autoseleccionarPrimerCliente(): void
    {
        $primerClienteConVentas = $this->clientes->firstWhere('tiene_ventas', true);

        if ($primerClienteConVentas) {
            $this->customer_id = $primerClienteConVentas->id;
        } else {
            $this->customer_id = $this->clientes->first()?->id;
        }

        $this->cargarProductosCliente();
    }

    public function cargarProductosCliente(): void
    {
        if (! $this->seller_id || ! $this->customer_id) {
            $this->items = [];

            return;
        }

        // Traer ventas del cliente en el mes y año origen
        $sales = Sale::where('seller_id', $this->seller_id)
            ->where('customer_id', $this->customer_id)
            ->whereYear('fecha', $this->anio_origen)
            ->whereMonth('fecha', $this->mes_origen)
            ->with(['productSales.product'])
            ->get();

        $productosAgrupados = [];

        foreach ($sales as $sale) {
            foreach ($sale->productSales as $ps) {
                $pId = $ps->product_id;
                if (! isset($productosAgrupados[$pId])) {
                    $productosAgrupados[$pId] = [
                        'product_id' => $pId,
                        'codigo' => $ps->product?->codigo ?? 'S/C',
                        'detalle' => $ps->product?->detalle ?? 'Producto no especificado',
                        'umd' => $ps->product?->umd ?? 'UND',
                        'cantidad_historica' => 0.0,
                    ];
                }
                $productosAgrupados[$pId]['cantidad_historica'] += (float) $ps->cantidad;
            }
        }

        $anioDestino = $this->anio_origen + 1;
        $mesDestino = $this->mes_origen;

        // Proyecciones guardadas previamente para este mismo periodo de destino
        $proyeccionesGuardadas = Projection::where('seller_id', $this->seller_id)
            ->where('customer_id', $this->customer_id)
            ->where('anio_destino', $anioDestino)
            ->where('mes_destino', $mesDestino)
            ->get()
            ->keyBy('product_id');

        $this->items = [];

        foreach ($productosAgrupados as $pId => $item) {
            $guardada = $proyeccionesGuardadas->get($pId);
            $cantHist = (float) $item['cantidad_historica'];

            if ($guardada) {
                $porcentaje = (float) $guardada->porcentaje_incremento;
                $cantProy = (float) $guardada->cantidad_proyectada;
                $isSaved = true;
            } else {
                $porcentaje = (float) ($this->porcentaje_general ?? 10.0);
                $cantProy = round($cantHist * (1 + ($porcentaje / 100)), 2);
                $isSaved = false;
            }

            $this->items[] = [
                'product_id' => $pId,
                'codigo' => $item['codigo'],
                'detalle' => $item['detalle'],
                'umd' => $item['umd'],
                'cantidad_historica' => $cantHist,
                'porcentaje_incremento' => $porcentaje,
                'cantidad_proyectada' => $cantProy,
                'is_saved' => $isSaved,
            ];
        }
    }

    public function aplicarIncrementoGeneral(): void
    {
        $porcentaje = (float) ($this->porcentaje_general ?? 0.0);

        foreach ($this->items as $index => $item) {
            $cantHist = (float) $item['cantidad_historica'];
            $this->items[$index]['porcentaje_incremento'] = $porcentaje;
            $this->items[$index]['cantidad_proyectada'] = round($cantHist * (1 + ($porcentaje / 100)), 2);
            $this->items[$index]['is_saved'] = false;
        }

        Notification::make()
            ->title("Se aplicó un incremento del {$porcentaje}% a todos los productos")
            ->info()
            ->send();
    }

    public function updatedItems(mixed $value, string $key): void
    {
        if (! str_contains($key, '.')) {
            return;
        }

        [$index, $field] = explode('.', $key, 2);
        $index = (int) $index;

        if ($field === 'porcentaje_incremento') {
            $this->recalcularPorcentaje($index);
        } elseif ($field === 'cantidad_proyectada') {
            $this->recalcularCantidad($index);
        }
    }

    public function recalcularPorcentaje(int $index): void
    {
        if (! isset($this->items[$index])) {
            return;
        }

        $cantHist = (float) $this->items[$index]['cantidad_historica'];
        $porcentaje = (float) $this->items[$index]['porcentaje_incremento'];

        $this->items[$index]['cantidad_proyectada'] = round($cantHist * (1 + ($porcentaje / 100)), 2);
        $this->items[$index]['is_saved'] = false;
    }

    public function recalcularCantidad(int $index): void
    {
        if (! isset($this->items[$index])) {
            return;
        }

        $cantHist = (float) $this->items[$index]['cantidad_historica'];
        $cantProy = (float) $this->items[$index]['cantidad_proyectada'];

        if ($cantHist > 0) {
            $porcentaje = round((($cantProy - $cantHist) / $cantHist) * 100, 2);
            $this->items[$index]['porcentaje_incremento'] = $porcentaje;
        }

        $this->items[$index]['is_saved'] = false;
    }

    public function guardar(): void
    {
        if (! $this->seller_id || ! $this->customer_id || empty($this->items)) {
            Notification::make()
                ->title('No hay datos para guardar')
                ->warning()
                ->send();

            return;
        }

        $anioDestino = $this->anio_origen + 1;
        $mesDestino = $this->mes_origen;

        foreach ($this->items as $index => $item) {
            Projection::updateOrCreate(
                [
                    'seller_id' => $this->seller_id,
                    'customer_id' => $this->customer_id,
                    'product_id' => $item['product_id'],
                    'anio_destino' => $anioDestino,
                    'mes_destino' => $mesDestino,
                ],
                [
                    'anio_origen' => $this->anio_origen,
                    'mes_origen' => $this->mes_origen,
                    'cantidad_historica' => $item['cantidad_historica'],
                    'porcentaje_incremento' => $item['porcentaje_incremento'],
                    'cantidad_proyectada' => $item['cantidad_proyectada'],
                ]
            );

            $this->items[$index]['is_saved'] = true;
        }

        Notification::make()
            ->title('Proyecciones guardadas correctamente')
            ->body('Se registraron las proyecciones para '.count($this->items)." productos del cliente para {$this->meses[$mesDestino]} {$anioDestino}.")
            ->success()
            ->send();
    }
}
