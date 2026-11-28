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

        // Obtener IDs de clientes con ventas en el periodo seleccionado
        $clientesConVentasIds = Sale::where('seller_id', $this->seller_id)
            ->whereYear('fecha', $this->anio_origen)
            ->whereMonth('fecha', $this->mes_origen)
            ->pluck('customer_id')
            ->unique()
            ->toArray();

        return Customer::where('seller_id', $this->seller_id)
            ->orderBy('razon_social')
            ->get()
            ->map(function ($cliente) use ($clientesConVentasIds) {
                $cliente->tiene_ventas = in_array($cliente->id, $clientesConVentasIds);

                return $cliente;
            })
            ->sortByDesc('tiene_ventas');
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
