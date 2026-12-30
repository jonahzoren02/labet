<?php

namespace App\Filament\Pages;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Projection;
use App\Models\Sale;
use App\Models\Seller;
use App\Models\SellerGoal;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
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

    public string $linea = 'todas';

    /**
     * IDs de vendedores seleccionados por el admin para filtrar los reportes globales/detallados.
     *
     * @var array<int, int|string>
     */
    public array $vendedores_reporte = [];

    public int $anio = 2026;

    public int $mes = 1;

    public ?int $customer_id = null;

    public ?float $meta_anual_input = 0.0;

    public ?int $nuevo_producto_id = null;

    public float $nueva_cantidad_proyectada = 1.0;

    public float $nuevo_precio = 0.0;

    public string $nueva_divisa = 'PEN';

    public float $tipo_cambio = 3.75;

    public bool $mostrarModalCliente = false;

    public string $nuevo_cliente_razon_social = '';

    public string $nuevo_cliente_ruc = '';

    public string $nuevo_cliente_pais = 'Perú';

    public string $nuevo_cliente_telefono = '';

    /**
     * Lista de productos agregados para proyectar al cliente en el mes y año seleccionados.
     *
     * @var array<int, array<string, mixed>>
     */
    public array $items = [];

    public static function canAccess(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user !== null && $user->hasRole(['admin', 'seller']);
    }

    public function mount(): void
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user && ! $user->hasRole('admin')) {
            $this->seller_id = $user->seller_id;
        } else {
            $this->seller_id = $user?->seller_id ?? Seller::orderBy('nombre')->first()?->id;
        }

        $this->anio = (int) date('Y') + 1;
        $this->mes = (int) date('n');

        $this->cargarMetaAnual();
        $this->autoseleccionarPrimerCliente();
    }

    public function hydrate(): void
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Garantiza que un vendedor nunca pueda consultar o alterar datos de otro vendedor.
        if ($user && ! $user->hasRole('admin')) {
            $this->seller_id = $user->seller_id;
        }
    }

    public function getEsAdminProperty(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user?->hasRole('admin') ?? false;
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

    public function getVendedoresFiltradosProperty(): Collection
    {
        return Seller::query()
            ->when($this->linea !== 'todas', fn ($q) => $q->where('linea', $this->linea))
            ->orderBy('nombre')
            ->get();
    }

    public function vendedoresReporteForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('vendedores_reporte')
                    ->label('Vendedores para reporte (opcional)')
                    ->placeholder('Todos los vendedores de la línea')
                    ->multiple()
                    ->searchable()
                    ->options(fn (): array => $this->vendedoresFiltrados
                        ->mapWithKeys(fn (Seller $s): array => [$s->id => "{$s->nombre} ({$s->linea})"])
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

        $aniosVentas = Sale::selectRaw("{$rawYear} as anio")
            ->whereNotNull('fecha')
            ->distinct()
            ->pluck('anio')
            ->map(fn ($a) => (int) $a)
            ->filter(fn ($a) => $a > 0)
            ->toArray();

        $aniosProyecciones = Projection::distinct()
            ->pluck('anio')
            ->map(fn ($a) => (int) $a)
            ->toArray();

        $aniosMetas = SellerGoal::distinct()
            ->pluck('anio')
            ->map(fn ($a) => (int) $a)
            ->toArray();

        $anioActual = (int) date('Y');
        $anios = array_unique(array_merge(
            $aniosVentas,
            $aniosProyecciones,
            $aniosMetas,
            [$anioActual, $anioActual + 1]
        ));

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

        $conteoPorCliente = Projection::where('seller_id', $this->seller_id)
            ->where('anio', $this->anio)
            ->where('mes', $this->mes)
            ->selectRaw('customer_id, COUNT(*) as total_productos, SUM(cantidad_proyectada) as total_cantidad')
            ->groupBy('customer_id')
            ->get()
            ->keyBy('customer_id');

        return Customer::where('seller_id', $this->seller_id)
            ->orderBy('razon_social')
            ->get()
            ->map(function (Customer $cliente) use ($conteoPorCliente) {
                $resumen = $conteoPorCliente->get($cliente->id);
                $cliente->productos_proyectados = (int) ($resumen->total_productos ?? 0);
                $cliente->cantidad_proyectada_mes = (float) ($resumen->total_cantidad ?? 0);

                return $cliente;
            });
    }

    public function getProductosDisponiblesProperty(): Collection
    {
        $idsEnLista = collect($this->items)->pluck('product_id')->filter()->all();

        return Product::query()
            ->when(! empty($idsEnLista), fn ($q) => $q->whereNotIn('id', $idsEnLista))
            ->orderBy('detalle')
            ->get();
    }

    public function productoForm(Schema $schema): Schema
    {
        $formato = fn (Product $prod): string => "[{$prod->codigo}] {$prod->detalle} ({$prod->umd})";

        return $schema
            ->components([
                Select::make('nuevo_producto_id')
                    ->label('Producto del Catálogo')
                    ->placeholder('-- Seleccionar Producto --')
                    ->searchable()
                    ->options(function () use ($formato): array {
                        $idsEnLista = collect($this->items)->pluck('product_id')->filter()->all();

                        return Product::query()
                            ->leftJoin('product_sales', 'products.id', '=', 'product_sales.product_id')
                            ->when(! empty($idsEnLista), fn ($q) => $q->whereNotIn('products.id', $idsEnLista))
                            ->select('products.id', 'products.codigo', 'products.detalle', 'products.umd')
                            ->selectRaw('COALESCE(SUM(product_sales.cantidad), 0) as total_vendido')
                            ->groupBy('products.id', 'products.codigo', 'products.detalle', 'products.umd')
                            ->orderByDesc('total_vendido')
                            ->orderBy('products.detalle')
                            ->limit(50)
                            ->get()
                            ->mapWithKeys(fn (Product $prod) => [$prod->id => $formato($prod)])
                            ->toArray();
                    })
                    ->getSearchResultsUsing(function (string $search) use ($formato): array {
                        $idsEnLista = collect($this->items)->pluck('product_id')->filter()->all();

                        return Product::query()
                            ->when(! empty($idsEnLista), fn ($q) => $q->whereNotIn('id', $idsEnLista))
                            ->where(function ($q) use ($search) {
                                $q->where('codigo', 'like', "%{$search}%")
                                    ->orWhere('detalle', 'like', "%{$search}%");
                            })
                            ->orderBy('detalle')
                            ->limit(50)
                            ->get()
                            ->mapWithKeys(fn (Product $prod) => [$prod->id => $formato($prod)])
                            ->toArray();
                    })
                    ->getOptionLabelUsing(function ($value) use ($formato): ?string {
                        $prod = Product::find($value);

                        return $prod ? $formato($prod) : null;
                    }),
            ]);
    }

    public function getResumenMensualProperty(): array
    {
        $tc = max(0.01, (float) $this->tipo_cambio);
        $resumen = [];
        foreach ($this->meses as $num => $nombre) {
            $resumen[$num] = [
                'mes' => $num,
                'nombre' => $nombre,
                'productos_count' => 0,
                'clientes_count' => 0,
                'cantidad_proyectada' => 0.0,
                'monto_pen' => 0.0,
                'monto_usd' => 0.0,
                'monto_usd_en_pen' => 0.0,
                'monto_total_pen' => 0.0,
            ];
        }

        if (! $this->seller_id) {
            return $resumen;
        }

        $filas = Projection::where('seller_id', $this->seller_id)
            ->where('anio', $this->anio)
            ->selectRaw("mes, COUNT(*) as productos_count, COUNT(DISTINCT customer_id) as clientes_count, SUM(cantidad_proyectada) as cantidad_proyectada, SUM(CASE WHEN divisa != 'USD' OR divisa IS NULL THEN cantidad_proyectada * precio ELSE 0 END) as monto_pen, SUM(CASE WHEN divisa = 'USD' THEN cantidad_proyectada * precio ELSE 0 END) as monto_usd")
            ->groupBy('mes')
            ->get();

        foreach ($filas as $fila) {
            $mes = (int) $fila->mes;
            if (! isset($resumen[$mes])) {
                continue;
            }

            $montoPen = (float) $fila->monto_pen;
            $montoUsd = (float) $fila->monto_usd;
            $montoUsdEnPen = $montoUsd * $tc;

            $resumen[$mes]['productos_count'] = (int) $fila->productos_count;
            $resumen[$mes]['clientes_count'] = (int) $fila->clientes_count;
            $resumen[$mes]['cantidad_proyectada'] = (float) $fila->cantidad_proyectada;
            $resumen[$mes]['monto_pen'] = $montoPen;
            $resumen[$mes]['monto_usd'] = $montoUsd;
            $resumen[$mes]['monto_usd_en_pen'] = $montoUsdEnPen;
            $resumen[$mes]['monto_total_pen'] = $montoPen + $montoUsdEnPen;
        }

        return $resumen;
    }

    public function getResumenAnualMetaProperty(): array
    {
        $tc = max(0.01, (float) $this->tipo_cambio);

        if (! $this->seller_id) {
            return [
                'total_vendido_anio' => 0.0,
                'total_vendido_monto' => 0.0,
                'total_proyectado_guardado' => 0.0,
                'total_proyectado_tiempo_real' => 0.0,
                'total_proyectado_monto_pen_tiempo_real' => 0.0,
                'total_proyectado_monto_usd_tiempo_real' => 0.0,
                'total_proyectado_usd_en_pen' => 0.0,
                'total_proyectado_monto_tiempo_real' => 0.0,
                'meta_anual' => 0.0,
                'faltante_meta' => 0.0,
                'excedente_meta' => 0.0,
                'porcentaje_avance' => 0.0,
            ];
        }

        $totalVendidoAnio = (float) DB::table('sales')
            ->join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
            ->where('sales.seller_id', $this->seller_id)
            ->whereYear('sales.fecha', $this->anio - 1)
            ->sum('product_sales.cantidad');

        $totalVendidoMonto = (float) DB::table('sales')
            ->where('seller_id', $this->seller_id)
            ->whereYear('fecha', $this->anio - 1)
            ->sum('total');

        $totalesProyectados = Projection::where('seller_id', $this->seller_id)
            ->where('anio', $this->anio)
            ->selectRaw("COALESCE(SUM(cantidad_proyectada), 0) as total_cantidad, COALESCE(SUM(CASE WHEN divisa != 'USD' OR divisa IS NULL THEN cantidad_proyectada * precio ELSE 0 END), 0) as total_monto_pen, COALESCE(SUM(CASE WHEN divisa = 'USD' THEN cantidad_proyectada * precio ELSE 0 END), 0) as total_monto_usd")
            ->first();

        $totalProyectadoGuardado = (float) ($totalesProyectados->total_cantidad ?? 0);
        $totalProyectadoMontoPenGuardado = (float) ($totalesProyectados->total_monto_pen ?? 0);
        $totalProyectadoMontoUsdGuardado = (float) ($totalesProyectados->total_monto_usd ?? 0);

        // Reemplaza en memoria lo guardado del cliente/mes actual por lo editado en vivo en pantalla.
        $totalProyectadoTiempoReal = $totalProyectadoGuardado;
        $totalProyectadoMontoPenTiempoReal = $totalProyectadoMontoPenGuardado;
        $totalProyectadoMontoUsdTiempoReal = $totalProyectadoMontoUsdGuardado;
        if ($this->customer_id) {
            $guardadoClienteMes = Projection::where('seller_id', $this->seller_id)
                ->where('customer_id', $this->customer_id)
                ->where('anio', $this->anio)
                ->where('mes', $this->mes)
                ->selectRaw("COALESCE(SUM(cantidad_proyectada), 0) as total_cantidad, COALESCE(SUM(CASE WHEN divisa != 'USD' OR divisa IS NULL THEN cantidad_proyectada * precio ELSE 0 END), 0) as total_monto_pen, COALESCE(SUM(CASE WHEN divisa = 'USD' THEN cantidad_proyectada * precio ELSE 0 END), 0) as total_monto_usd")
                ->first();

            $enPantallaCantidad = (float) collect($this->items)->sum(fn ($item) => (float) ($item['cantidad_proyectada'] ?? 0));
            $enPantallaMontoPen = (float) collect($this->items)->sum(fn ($item) => ($item['divisa'] ?? 'PEN') !== 'USD' ? (float) ($item['cantidad_proyectada'] ?? 0) * (float) ($item['precio'] ?? 0) : 0.0);
            $enPantallaMontoUsd = (float) collect($this->items)->sum(fn ($item) => ($item['divisa'] ?? 'PEN') === 'USD' ? (float) ($item['cantidad_proyectada'] ?? 0) * (float) ($item['precio'] ?? 0) : 0.0);

            $totalProyectadoTiempoReal = max(0.0, $totalProyectadoGuardado - (float) ($guardadoClienteMes->total_cantidad ?? 0) + $enPantallaCantidad);
            $totalProyectadoMontoPenTiempoReal = max(0.0, $totalProyectadoMontoPenGuardado - (float) ($guardadoClienteMes->total_monto_pen ?? 0) + $enPantallaMontoPen);
            $totalProyectadoMontoUsdTiempoReal = max(0.0, $totalProyectadoMontoUsdGuardado - (float) ($guardadoClienteMes->total_monto_usd ?? 0) + $enPantallaMontoUsd);
        }

        $totalProyectadoUsdEnPen = $totalProyectadoMontoUsdTiempoReal * $tc;
        $totalProyectadoMontoTiempoReal = $totalProyectadoMontoPenTiempoReal + $totalProyectadoUsdEnPen;

        $metaAnual = (float) (SellerGoal::where('seller_id', $this->seller_id)
            ->where('anio', $this->anio)
            ->value('meta_anual') ?? 0);

        return [
            'total_vendido_anio' => $totalVendidoAnio,
            'total_vendido_monto' => $totalVendidoMonto,
            'total_proyectado_guardado' => $totalProyectadoGuardado,
            'total_proyectado_tiempo_real' => $totalProyectadoTiempoReal,
            'total_proyectado_monto_pen_tiempo_real' => $totalProyectadoMontoPenTiempoReal,
            'total_proyectado_monto_usd_tiempo_real' => $totalProyectadoMontoUsdTiempoReal,
            'total_proyectado_usd_en_pen' => $totalProyectadoUsdEnPen,
            'total_proyectado_monto_tiempo_real' => $totalProyectadoMontoTiempoReal,
            'meta_anual' => $metaAnual,
            'faltante_meta' => max(0.0, $metaAnual - $totalProyectadoTiempoReal),
            'excedente_meta' => max(0.0, $totalProyectadoTiempoReal - $metaAnual),
            'porcentaje_avance' => $metaAnual > 0 ? round(($totalProyectadoTiempoReal / $metaAnual) * 100, 1) : 0.0,
        ];
    }

    public function updatedTipoCambio(): void
    {
        $this->tipo_cambio = max(0.01, (float) $this->tipo_cambio);
    }

    public function updatedLinea(): void
    {
        if (! $this->esAdmin) {
            $this->linea = 'todas';
            $this->vendedores_reporte = [];

            return;
        }

        $vendedores = $this->vendedoresFiltrados;
        $idsPermitidos = $vendedores->pluck('id')->all();
        $this->vendedores_reporte = array_values(array_filter(
            $this->vendedores_reporte,
            fn ($id) => in_array((int) $id, $idsPermitidos, true)
        ));

        if (! $vendedores->contains('id', $this->seller_id)) {
            $this->seller_id = $vendedores->first()?->id;
            $this->updatedSellerId();
        }
    }

    public function updatedSellerId(): void
    {
        if (! $this->esAdmin) {
            $this->seller_id = Auth::user()?->seller_id;
        }

        $this->customer_id = null;
        $this->cargarMetaAnual();
        $this->autoseleccionarPrimerCliente();
    }

    public function updatedAnio(): void
    {
        $this->cargarMetaAnual();
        $this->cargarProyeccionesCliente();
    }

    public function updatedMes(): void
    {
        $this->cargarProyeccionesCliente();
    }

    public function updatedCustomerId(): void
    {
        $this->cargarProyeccionesCliente();
    }

    public function seleccionarMes(int $mes): void
    {
        if (! isset($this->meses[$mes])) {
            return;
        }

        $this->mes = $mes;
        $this->cargarProyeccionesCliente();
    }

    public function seleccionarCliente(int $customerId): void
    {
        $this->customer_id = $customerId;
        $this->cargarProyeccionesCliente();
    }

    public function cargarMetaAnual(): void
    {
        if (! $this->seller_id) {
            $this->meta_anual_input = 0.0;

            return;
        }

        $this->meta_anual_input = (float) (SellerGoal::where('seller_id', $this->seller_id)
            ->where('anio', $this->anio)
            ->value('meta_anual') ?? 0);
    }

    public function guardarMetaAnual(): void
    {
        if (! $this->esAdmin || ! $this->seller_id) {
            return;
        }

        $valor = max(0.0, (float) ($this->meta_anual_input ?? 0));

        SellerGoal::updateOrCreate(
            [
                'seller_id' => $this->seller_id,
                'anio' => $this->anio,
            ],
            [
                'meta_anual' => $valor,
            ]
        );

        $this->meta_anual_input = $valor;

        Notification::make()
            ->title("Meta anual {$this->anio} actualizada")
            ->body('Se asignó una meta de '.number_format($valor, 2)." unidades para {$this->vendedorActual?->nombre}.")
            ->success()
            ->send();
    }

    public function autoseleccionarPrimerCliente(): void
    {
        $this->customer_id = $this->clientes->first()?->id;
        $this->cargarProyeccionesCliente();
    }

    public function cargarProyeccionesCliente(): void
    {
        if (! $this->seller_id || ! $this->customer_id) {
            $this->items = [];

            return;
        }

        // Verifica pertenencia del cliente al vendedor actual.
        $clienteValido = Customer::where('id', $this->customer_id)
            ->where('seller_id', $this->seller_id)
            ->exists();

        if (! $clienteValido) {
            $this->customer_id = null;
            $this->items = [];

            return;
        }

        $proyecciones = Projection::where('seller_id', $this->seller_id)
            ->where('customer_id', $this->customer_id)
            ->where('anio', $this->anio)
            ->where('mes', $this->mes)
            ->with('product')
            ->orderBy('id')
            ->get();

        $this->items = $proyecciones->map(fn (Projection $proy) => [
            'product_id' => $proy->product_id,
            'codigo' => $proy->product?->codigo ?? 'S/C',
            'detalle' => $proy->product?->detalle ?? 'Producto no especificado',
            'umd' => $proy->product?->umd ?? 'UND',
            'cantidad_proyectada' => (float) $proy->cantidad_proyectada,
            'precio' => (float) ($proy->precio ?? 0),
            'divisa' => $this->normalizarDivisa($proy->divisa),
            'is_saved' => true,
        ])->values()->toArray();
    }

    public function agregarProducto(): void
    {
        if (! $this->seller_id || ! $this->customer_id) {
            Notification::make()
                ->title('Selecciona un cliente primero')
                ->warning()
                ->send();

            return;
        }

        if (! $this->nuevo_producto_id) {
            Notification::make()
                ->title('Selecciona un producto para agregar')
                ->warning()
                ->send();

            return;
        }

        $producto = Product::find($this->nuevo_producto_id);
        if (! $producto) {
            return;
        }

        $cantidad = max(0.0, (float) $this->nueva_cantidad_proyectada);
        $precio = max(0.0, (float) $this->nuevo_precio);
        $divisa = $this->normalizarDivisa($this->nueva_divisa);

        foreach ($this->items as $index => $item) {
            if ((int) $item['product_id'] === $producto->id) {
                $this->items[$index]['cantidad_proyectada'] = $cantidad;
                $this->items[$index]['precio'] = $precio;
                $this->items[$index]['divisa'] = $divisa;
                $this->items[$index]['is_saved'] = false;
                $this->nuevo_producto_id = null;
                $this->nueva_cantidad_proyectada = 1.0;
                $this->nuevo_precio = 0.0;
                $this->nueva_divisa = 'PEN';

                return;
            }
        }

        $this->items[] = [
            'product_id' => $producto->id,
            'codigo' => $producto->codigo ?? 'S/C',
            'detalle' => $producto->detalle ?? 'Producto',
            'umd' => $producto->umd ?? 'UND',
            'cantidad_proyectada' => $cantidad,
            'precio' => $precio,
            'divisa' => $divisa,
            'is_saved' => false,
        ];

        $this->nuevo_producto_id = null;
        $this->nueva_cantidad_proyectada = 1.0;
        $this->nuevo_precio = 0.0;
        $this->nueva_divisa = 'PEN';
    }

    public function quitarProducto(int $index): void
    {
        if (! isset($this->items[$index])) {
            return;
        }

        $productId = (int) $this->items[$index]['product_id'];

        if ($this->seller_id && $this->customer_id) {
            Projection::where('seller_id', $this->seller_id)
                ->where('customer_id', $this->customer_id)
                ->where('product_id', $productId)
                ->where('anio', $this->anio)
                ->where('mes', $this->mes)
                ->delete();
        }

        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function updatedItems(mixed $value, string $key): void
    {
        if (! str_contains($key, '.')) {
            return;
        }

        [$index, $field] = explode('.', $key, 2);
        $index = (int) $index;

        if (in_array($field, ['cantidad_proyectada', 'precio'], true) && isset($this->items[$index])) {
            $this->items[$index][$field] = max(0.0, (float) $this->items[$index][$field]);
            $this->items[$index]['is_saved'] = false;
        } elseif ($field === 'divisa' && isset($this->items[$index])) {
            $this->items[$index]['divisa'] = $this->normalizarDivisa((string) $this->items[$index]['divisa']);
            $this->items[$index]['is_saved'] = false;
        }
    }

    public function guardar(): void
    {
        if (! $this->seller_id || ! $this->customer_id || empty($this->items)) {
            Notification::make()
                ->title('No hay productos para guardar')
                ->warning()
                ->send();

            return;
        }

        foreach ($this->items as $index => $item) {
            $cantidad = max(0.0, (float) $item['cantidad_proyectada']);
            $precio = max(0.0, (float) ($item['precio'] ?? 0));
            $divisa = $this->normalizarDivisa($item['divisa'] ?? 'PEN');

            Projection::updateOrCreate(
                [
                    'seller_id' => $this->seller_id,
                    'customer_id' => $this->customer_id,
                    'product_id' => $item['product_id'],
                    'anio' => $this->anio,
                    'mes' => $this->mes,
                ],
                [
                    'cantidad_proyectada' => $cantidad,
                    'precio' => $precio,
                    'divisa' => $divisa,
                ]
            );

            $this->items[$index]['cantidad_proyectada'] = $cantidad;
            $this->items[$index]['precio'] = $precio;
            $this->items[$index]['divisa'] = $divisa;
            $this->items[$index]['is_saved'] = true;
        }

        Notification::make()
            ->title('Proyecciones guardadas correctamente')
            ->body('Se registraron '.count($this->items)." productos para {$this->meses[$this->mes]} {$this->anio}.")
            ->success()
            ->send();
    }

    public function abrirModalNuevoCliente(): void
    {
        $this->nuevo_cliente_razon_social = '';
        $this->nuevo_cliente_ruc = '';
        $this->nuevo_cliente_pais = 'Perú';
        $this->nuevo_cliente_telefono = '';
        $this->mostrarModalCliente = true;
    }

    public function cerrarModalNuevoCliente(): void
    {
        $this->mostrarModalCliente = false;
    }

    public function crearClienteRapido(): void
    {
        if (! $this->seller_id) {
            Notification::make()
                ->title('No hay un vendedor seleccionado')
                ->danger()
                ->send();

            return;
        }

        $validated = $this->validate([
            'nuevo_cliente_razon_social' => ['required', 'string', 'max:255'],
            'nuevo_cliente_ruc' => ['nullable', 'string', 'max:20'],
            'nuevo_cliente_pais' => ['required', 'string', 'max:100'],
            'nuevo_cliente_telefono' => ['nullable', 'string', 'max:50'],
        ], [
            'nuevo_cliente_razon_social.required' => 'La razón social es obligatoria.',
            'nuevo_cliente_pais.required' => 'El país es obligatorio.',
        ]);

        $cliente = Customer::create([
            'razon_social' => $validated['nuevo_cliente_razon_social'],
            'ruc' => $validated['nuevo_cliente_ruc'] ?: null,
            'pais' => $validated['nuevo_cliente_pais'],
            'telefono' => $validated['nuevo_cliente_telefono'] ?: null,
            'seller_id' => $this->seller_id,
            'estatus' => 'activo',
        ]);

        $this->mostrarModalCliente = false;
        $this->customer_id = $cliente->id;
        $this->cargarProyeccionesCliente();

        Notification::make()
            ->title('Cliente creado')
            ->body("Se registró {$cliente->razon_social} y quedó seleccionado para proyectar.")
            ->success()
            ->send();
    }

    public function descargarCsv(bool $global = false): ?StreamedResponse
    {
        $datos = $this->prepararDatosReporte($global);
        if ($datos === null) {
            return null;
        }

        $sufijo = $datos['esGlobal']
            ? ($datos['lineaFiltro'] ? str($datos['lineaFiltro'])->slug('_')->toString() : 'global')
            : str($datos['vendedorNombre'] ?? 'vendedor')->slug('_')->toString();
        $filename = "proyecciones_{$datos['anio']}_{$sufijo}.csv";

        return response()->streamDownload(function () use ($datos): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // BOM UTF-8 para compatibilidad de tildes en Excel.
            fwrite($handle, "\xEF\xBB\xBF");

            $encabezado = ['Vendedor', 'Línea', 'Tipo Cambio'];
            foreach ($this->meses as $nombreMes) {
                $abrev = mb_substr($nombreMes, 0, 3);
                $encabezado[] = "{$abrev} Cant.";
                $encabezado[] = "{$abrev} PEN";
                $encabezado[] = "{$abrev} USD";
                $encabezado[] = "{$abrev} USD->PEN";
                $encabezado[] = "{$abrev} Total S/";
            }
            $encabezado[] = 'Total Cantidad';
            $encabezado[] = 'Total PEN';
            $encabezado[] = 'Total USD';
            $encabezado[] = 'Total USD->PEN';
            $encabezado[] = 'Total General S/';
            fputcsv($handle, $encabezado);

            $tcTexto = number_format($datos['tipoCambio'], 2, '.', '');

            foreach ($datos['filas'] as $fila) {
                $linea = [$fila['vendedor'], $fila['linea'], $tcTexto];
                foreach ($this->meses as $numMes => $nombreMes) {
                    $linea[] = number_format($fila['meses'][$numMes]['cantidad'], 2, '.', '');
                    $linea[] = number_format($fila['meses'][$numMes]['monto_pen'], 2, '.', '');
                    $linea[] = number_format($fila['meses'][$numMes]['monto_usd'], 2, '.', '');
                    $linea[] = number_format($fila['meses'][$numMes]['monto_usd_en_pen'], 2, '.', '');
                    $linea[] = number_format($fila['meses'][$numMes]['monto_total_pen'], 2, '.', '');
                }
                $linea[] = number_format($fila['total_cantidad'], 2, '.', '');
                $linea[] = number_format($fila['total_monto_pen'], 2, '.', '');
                $linea[] = number_format($fila['total_monto_usd'], 2, '.', '');
                $linea[] = number_format($fila['total_usd_en_pen'], 2, '.', '');
                $linea[] = number_format($fila['total_monto_total_pen'], 2, '.', '');
                fputcsv($handle, $linea);
            }

            if ($datos['esGlobal'] && count($datos['filas']) > 1) {
                $totales = ['TOTAL GENERAL', '', $tcTexto];
                foreach ($this->meses as $numMes => $nombreMes) {
                    $totales[] = number_format($datos['totales']['meses'][$numMes]['cantidad'], 2, '.', '');
                    $totales[] = number_format($datos['totales']['meses'][$numMes]['monto_pen'], 2, '.', '');
                    $totales[] = number_format($datos['totales']['meses'][$numMes]['monto_usd'], 2, '.', '');
                    $totales[] = number_format($datos['totales']['meses'][$numMes]['monto_usd_en_pen'], 2, '.', '');
                    $totales[] = number_format($datos['totales']['meses'][$numMes]['monto_total_pen'], 2, '.', '');
                }
                $totales[] = number_format($datos['totales']['total_cantidad'], 2, '.', '');
                $totales[] = number_format($datos['totales']['total_monto_pen'], 2, '.', '');
                $totales[] = number_format($datos['totales']['total_monto_usd'], 2, '.', '');
                $totales[] = number_format($datos['totales']['total_usd_en_pen'], 2, '.', '');
                $totales[] = number_format($datos['totales']['total_monto_total_pen'], 2, '.', '');
                fputcsv($handle, $totales);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function descargarPdf(bool $global = false): ?StreamedResponse
    {
        $datos = $this->prepararDatosReporte($global);
        if ($datos === null) {
            return null;
        }

        $html = view('filament.pages.proyeccion-pdf', [
            'anio' => $datos['anio'],
            'esGlobal' => $datos['esGlobal'],
            'lineaFiltro' => $datos['lineaFiltro'],
            'seleccionParcial' => $datos['seleccionParcial'],
            'vendedorNombre' => $datos['vendedorNombre'],
            'tipoCambio' => $datos['tipoCambio'],
            'meses' => $this->meses,
            'filas' => $datos['filas'],
            'totales' => $datos['totales'],
        ])->render();

        $pdfFacade = 'Barryvdh\\DomPDF\\Facade\\Pdf';
        if (class_exists($pdfFacade)) {
            $sufijo = $datos['esGlobal']
                ? ($datos['lineaFiltro'] ? str($datos['lineaFiltro'])->slug('_')->toString() : 'global')
                : str($datos['vendedorNombre'] ?? 'vendedor')->slug('_')->toString();
            $filename = "proyecciones_{$datos['anio']}_{$sufijo}.pdf";

            return response()->streamDownload(function () use ($pdfFacade, $html): void {
                echo $pdfFacade::loadHTML($html)->setPaper('a4', 'landscape')->output();
            }, $filename, [
                'Content-Type' => 'application/pdf',
            ]);
        }

        $this->dispatch('imprimir-proyeccion-pdf', html: $html);

        return null;
    }

    public function descargarDetalleExcel(): ?StreamedResponse
    {
        $datos = $this->prepararDatosReporteDetallado();
        if ($datos === null) {
            return null;
        }

        $sufijo = $datos['lineaFiltro'] ? str($datos['lineaFiltro'])->slug('_')->toString() : 'global';
        $filename = "proyecciones_detallado_{$datos['anio']}_{$sufijo}.xls";

        $html = view('filament.pages.proyeccion-detalle-reporte', [
            'anio' => $datos['anio'],
            'lineaFiltro' => $datos['lineaFiltro'],
            'seleccionParcial' => $datos['seleccionParcial'],
            'tipoCambio' => $datos['tipoCambio'],
            'meses' => $this->meses,
            'lineas' => $datos['lineas'],
            'resumenGlobalMensualProductos' => $datos['resumenGlobalMensualProductos'],
            'resumenGlobalAnualProductos' => $datos['resumenGlobalAnualProductos'],
            'totalesGlobales' => $datos['totalesGlobales'],
            'esExcel' => true,
        ])->render();

        return response()->streamDownload(function () use ($html): void {
            echo "\xEF\xBB\xBF" . $html;
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    public function descargarDetallePdf(): ?StreamedResponse
    {
        $datos = $this->prepararDatosReporteDetallado();
        if ($datos === null) {
            return null;
        }

        $html = view('filament.pages.proyeccion-detalle-reporte', [
            'anio' => $datos['anio'],
            'lineaFiltro' => $datos['lineaFiltro'],
            'seleccionParcial' => $datos['seleccionParcial'],
            'tipoCambio' => $datos['tipoCambio'],
            'meses' => $this->meses,
            'lineas' => $datos['lineas'],
            'resumenGlobalMensualProductos' => $datos['resumenGlobalMensualProductos'],
            'resumenGlobalAnualProductos' => $datos['resumenGlobalAnualProductos'],
            'totalesGlobales' => $datos['totalesGlobales'],
            'esExcel' => false,
        ])->render();

        $pdfFacade = 'Barryvdh\\DomPDF\\Facade\\Pdf';
        if (class_exists($pdfFacade)) {
            $sufijo = $datos['lineaFiltro'] ? str($datos['lineaFiltro'])->slug('_')->toString() : 'global';
            $filename = "proyecciones_detallado_{$datos['anio']}_{$sufijo}.pdf";

            return response()->streamDownload(function () use ($pdfFacade, $html): void {
                echo $pdfFacade::loadHTML($html)->setPaper('a4', 'landscape')->output();
            }, $filename, [
                'Content-Type' => 'application/pdf',
            ]);
        }

        $this->dispatch('imprimir-proyeccion-pdf', html: $html);

        return null;
    }

    /**
     * @return array{
     *     anio: int,
     *     esGlobal: bool,
     *     lineaFiltro: ?string,
     *     seleccionParcial: bool,
     *     vendedorNombre: ?string,
     *     tipoCambio: float,
     *     filas: array<int, array<string, mixed>>,
     *     totales: array<string, mixed>
     * }|null
     */
    private function prepararDatosReporte(bool $global): ?array
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user || ! $user->hasRole(['admin', 'seller'])) {
            return null;
        }

        $esAdmin = $this->esAdmin;
        $esGlobal = $esAdmin && $global;
        $sellerId = $esAdmin ? ($esGlobal ? null : $this->seller_id) : $user->seller_id;
        $lineaFiltro = $esGlobal && $this->linea !== 'todas' ? $this->linea : null;
        $vendedoresSeleccionados = ($esGlobal && ! empty($this->vendedores_reporte))
            ? array_values(array_filter(array_map('intval', $this->vendedores_reporte)))
            : [];

        if (! $esGlobal && ! $sellerId) {
            Notification::make()
                ->title('Selecciona un vendedor para descargar el reporte')
                ->warning()
                ->send();

            return null;
        }

        $sellers = Seller::query()
            ->when($sellerId !== null, fn ($q) => $q->where('id', $sellerId))
            ->when($lineaFiltro !== null, fn ($q) => $q->where('linea', $lineaFiltro))
            ->when(! empty($vendedoresSeleccionados), fn ($q) => $q->whereIn('id', $vendedoresSeleccionados))
            ->orderBy('nombre')
            ->get();

        if ($sellers->isEmpty()) {
            Notification::make()
                ->title('No se encontraron vendedores para el reporte')
                ->warning()
                ->send();

            return null;
        }

        $tc = max(0.01, (float) $this->tipo_cambio);
        $sellerIds = $sellers->pluck('id')->all();

        $proyecciones = Projection::query()
            ->where('anio', $this->anio)
            ->whereIn('seller_id', $sellerIds)
            ->selectRaw("seller_id, mes, COALESCE(SUM(cantidad_proyectada), 0) as cantidad, COALESCE(SUM(CASE WHEN divisa != 'USD' OR divisa IS NULL THEN cantidad_proyectada * precio ELSE 0 END), 0) as monto_pen, COALESCE(SUM(CASE WHEN divisa = 'USD' THEN cantidad_proyectada * precio ELSE 0 END), 0) as monto_usd")
            ->groupBy('seller_id', 'mes')
            ->get()
            ->groupBy('seller_id');

        $totalesGlobales = [
            'meses' => [],
            'total_cantidad' => 0.0,
            'total_monto_pen' => 0.0,
            'total_monto_usd' => 0.0,
            'total_usd_en_pen' => 0.0,
            'total_monto_total_pen' => 0.0,
        ];
        foreach ($this->meses as $numMes => $nombreMes) {
            $totalesGlobales['meses'][$numMes] = [
                'cantidad' => 0.0,
                'monto_pen' => 0.0,
                'monto_usd' => 0.0,
                'monto_usd_en_pen' => 0.0,
                'monto_total_pen' => 0.0,
            ];
        }

        $filas = [];
        foreach ($sellers as $seller) {
            $porMes = ($proyecciones->get($seller->id) ?? collect())->keyBy('mes');
            $mesesFila = [];
            $totalCantidad = 0.0;
            $totalMontoPen = 0.0;
            $totalMontoUsd = 0.0;
            $totalUsdEnPen = 0.0;
            $totalMontoTotalPen = 0.0;

            foreach ($this->meses as $numMes => $nombreMes) {
                $registro = $porMes->get($numMes);
                $cantidad = (float) ($registro->cantidad ?? 0);
                $montoPen = (float) ($registro->monto_pen ?? 0);
                $montoUsd = (float) ($registro->monto_usd ?? 0);
                $usdEnPen = $montoUsd * $tc;
                $totalMesPen = $montoPen + $usdEnPen;

                $mesesFila[$numMes] = [
                    'cantidad' => $cantidad,
                    'monto_pen' => $montoPen,
                    'monto_usd' => $montoUsd,
                    'monto_usd_en_pen' => $usdEnPen,
                    'monto_total_pen' => $totalMesPen,
                ];
                $totalCantidad += $cantidad;
                $totalMontoPen += $montoPen;
                $totalMontoUsd += $montoUsd;
                $totalUsdEnPen += $usdEnPen;
                $totalMontoTotalPen += $totalMesPen;

                $totalesGlobales['meses'][$numMes]['cantidad'] += $cantidad;
                $totalesGlobales['meses'][$numMes]['monto_pen'] += $montoPen;
                $totalesGlobales['meses'][$numMes]['monto_usd'] += $montoUsd;
                $totalesGlobales['meses'][$numMes]['monto_usd_en_pen'] += $usdEnPen;
                $totalesGlobales['meses'][$numMes]['monto_total_pen'] += $totalMesPen;
            }

            $totalesGlobales['total_cantidad'] += $totalCantidad;
            $totalesGlobales['total_monto_pen'] += $totalMontoPen;
            $totalesGlobales['total_monto_usd'] += $totalMontoUsd;
            $totalesGlobales['total_usd_en_pen'] += $totalUsdEnPen;
            $totalesGlobales['total_monto_total_pen'] += $totalMontoTotalPen;

            $filas[] = [
                'vendedor' => $seller->nombre,
                'linea' => $seller->linea ?? '',
                'meses' => $mesesFila,
                'total_cantidad' => $totalCantidad,
                'total_monto_pen' => $totalMontoPen,
                'total_monto_usd' => $totalMontoUsd,
                'total_usd_en_pen' => $totalUsdEnPen,
                'total_monto_total_pen' => $totalMontoTotalPen,
            ];
        }

        return [
            'anio' => $this->anio,
            'esGlobal' => $esGlobal,
            'lineaFiltro' => $lineaFiltro,
            'seleccionParcial' => ! empty($vendedoresSeleccionados),
            'vendedorNombre' => $esGlobal ? null : $sellers->first()?->nombre,
            'tipoCambio' => $tc,
            'filas' => $filas,
            'totales' => $totalesGlobales,
        ];
    }

    private function normalizarDivisa(?string $divisa): string
    {
        return strtoupper((string) $divisa) === 'USD' ? 'USD' : 'PEN';
    }

    /**
     * @return array<string, mixed>|null
     */
    private function prepararDatosReporteDetallado(): ?array
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user || ! $this->esAdmin) {
            return null;
        }

        $lineaFiltro = $this->linea !== 'todas' ? $this->linea : null;
        $vendedoresSeleccionados = ! empty($this->vendedores_reporte)
            ? array_values(array_filter(array_map('intval', $this->vendedores_reporte)))
            : [];

        $sellers = Seller::query()
            ->when($lineaFiltro !== null, fn ($q) => $q->where('linea', $lineaFiltro))
            ->when(! empty($vendedoresSeleccionados), fn ($q) => $q->whereIn('id', $vendedoresSeleccionados))
            ->orderBy('linea')
            ->orderBy('nombre')
            ->get();

        if ($sellers->isEmpty()) {
            Notification::make()
                ->title('No se encontraron vendedores para el reporte detallado')
                ->warning()
                ->send();

            return null;
        }

        $tc = max(0.01, (float) $this->tipo_cambio);
        $proyeccionesPorVendedor = Projection::query()
            ->where('anio', $this->anio)
            ->whereIn('seller_id', $sellers->pluck('id')->all())
            ->with(['customer:id,razon_social', 'product:id,codigo,detalle,umd'])
            ->orderBy('mes')
            ->orderBy('customer_id')
            ->orderBy('id')
            ->get()
            ->groupBy('seller_id');

        $lineasAgrupadas = [];
        $globalMensualProductos = [];
        $globalMensualTotales = [];
        $globalAnualProductos = [];
        $totalesGlobales = [
            'cantidad' => 0.0,
            'monto_pen' => 0.0,
            'monto_usd' => 0.0,
            'monto_usd_en_pen' => 0.0,
            'monto_total_pen' => 0.0,
        ];

        foreach ($sellers as $seller) {
            $nombreLinea = trim((string) ($seller->linea ?? '')) !== '' ? (string) $seller->linea : 'Sin línea';

            if (! isset($lineasAgrupadas[$nombreLinea])) {
                $lineasAgrupadas[$nombreLinea] = [
                    'linea' => $nombreLinea,
                    'vendedores' => [],
                    'totales' => [
                        'cantidad' => 0.0,
                        'monto_pen' => 0.0,
                        'monto_usd' => 0.0,
                        'monto_usd_en_pen' => 0.0,
                        'monto_total_pen' => 0.0,
                    ],
                ];
            }

            $registrosVendedor = ($proyeccionesPorVendedor->get($seller->id) ?? collect())->groupBy('mes');
            $resumenMensual = [];
            $mesesDetalle = [];
            $vendedorAnualProductos = [];
            $totalVendedor = [
                'cantidad' => 0.0,
                'monto_pen' => 0.0,
                'monto_usd' => 0.0,
                'monto_usd_en_pen' => 0.0,
                'monto_total_pen' => 0.0,
            ];

            foreach ($this->meses as $numMes => $nombreMes) {
                $itemsMes = $registrosVendedor->get($numMes) ?? collect();
                $agrupadosPorProducto = [];
                $totMes = [
                    'cantidad' => 0.0,
                    'monto_pen' => 0.0,
                    'monto_usd' => 0.0,
                    'monto_usd_en_pen' => 0.0,
                    'monto_total_pen' => 0.0,
                ];

                if (! isset($globalMensualTotales[$numMes])) {
                    $globalMensualTotales[$numMes] = [
                        'cantidad' => 0.0,
                        'monto_pen' => 0.0,
                        'monto_usd' => 0.0,
                        'monto_usd_en_pen' => 0.0,
                        'monto_total_pen' => 0.0,
                    ];
                    $globalMensualProductos[$numMes] = [];
                }

                foreach ($itemsMes as $proy) {
                    $cantidad = (float) $proy->cantidad_proyectada;
                    $precio = (float) ($proy->precio ?? 0);
                    $divisa = $this->normalizarDivisa($proy->divisa);
                    $totalOrigen = $cantidad * $precio;
                    $totalSoles = $divisa === 'USD' ? $totalOrigen * $tc : $totalOrigen;

                    $productKey = (string) $proy->product_id;
                    $productoNombre = ($proy->product?->codigo ? "[{$proy->product->codigo}] " : '') . ($proy->product?->detalle ?? 'Producto');
                    $unidad = $proy->product?->umd ?? 'UND';

                    $this->acumularProductoConsolidado($agrupadosPorProducto, $productKey, $productoNombre, $unidad, $cantidad, $totalSoles, $divisa);
                    $this->acumularProductoConsolidado($vendedorAnualProductos, $productKey, $productoNombre, $unidad, $cantidad, $totalSoles, $divisa);
                    $this->acumularProductoConsolidado($globalMensualProductos[$numMes], $productKey, $productoNombre, $unidad, $cantidad, $totalSoles, $divisa);
                    $this->acumularProductoConsolidado($globalAnualProductos, $productKey, $productoNombre, $unidad, $cantidad, $totalSoles, $divisa);

                    $totMes['cantidad'] += $cantidad;
                    $globalMensualTotales[$numMes]['cantidad'] += $cantidad;
                    if ($divisa === 'USD') {
                        $totMes['monto_usd'] += $totalOrigen;
                        $totMes['monto_usd_en_pen'] += $totalSoles;
                        $globalMensualTotales[$numMes]['monto_usd'] += $totalOrigen;
                        $globalMensualTotales[$numMes]['monto_usd_en_pen'] += $totalSoles;
                    } else {
                        $totMes['monto_pen'] += $totalOrigen;
                        $globalMensualTotales[$numMes]['monto_pen'] += $totalOrigen;
                    }
                    $totMes['monto_total_pen'] += $totalSoles;
                    $globalMensualTotales[$numMes]['monto_total_pen'] += $totalSoles;
                }

                $filasMes = $this->finalizarProductosConsolidados($agrupadosPorProducto, $tc);
                $resumenMensual[$numMes] = array_merge(['mes' => $numMes, 'nombre' => $nombreMes], $totMes);

                if (! empty($filasMes)) {
                    $mesesDetalle[$numMes] = [
                        'mes' => $numMes,
                        'nombre' => $nombreMes,
                        'filas' => $filasMes,
                        'totales' => $totMes,
                    ];
                }

                foreach (['cantidad', 'monto_pen', 'monto_usd', 'monto_usd_en_pen', 'monto_total_pen'] as $campo) {
                    $totalVendedor[$campo] += $totMes[$campo];
                }
            }

            foreach (['cantidad', 'monto_pen', 'monto_usd', 'monto_usd_en_pen', 'monto_total_pen'] as $campo) {
                $lineasAgrupadas[$nombreLinea]['totales'][$campo] += $totalVendedor[$campo];
                $totalesGlobales[$campo] += $totalVendedor[$campo];
            }

            $lineasAgrupadas[$nombreLinea]['vendedores'][] = [
                'nombre' => $seller->nombre,
                'linea' => $nombreLinea,
                'meses_detalle' => $mesesDetalle,
                'resumen_mensual' => $resumenMensual,
                'resumen_productos_anual' => $this->finalizarProductosConsolidados($vendedorAnualProductos, $tc),
                'total_anual' => $totalVendedor,
            ];
        }

        $resumenGlobalMensualProductos = [];
        foreach ($this->meses as $numMes => $nombreMes) {
            $filasGlobalMes = $this->finalizarProductosConsolidados($globalMensualProductos[$numMes] ?? [], $tc);
            if (! empty($filasGlobalMes)) {
                $resumenGlobalMensualProductos[$numMes] = [
                    'mes' => $numMes,
                    'nombre' => $nombreMes,
                    'filas' => $filasGlobalMes,
                    'totales' => $globalMensualTotales[$numMes],
                ];
            }
        }

        return [
            'anio' => $this->anio,
            'lineaFiltro' => $lineaFiltro,
            'seleccionParcial' => ! empty($vendedoresSeleccionados),
            'tipoCambio' => $tc,
            'lineas' => array_values($lineasAgrupadas),
            'resumenGlobalMensualProductos' => $resumenGlobalMensualProductos,
            'resumenGlobalAnualProductos' => $this->finalizarProductosConsolidados($globalAnualProductos, $tc),
            'totalesGlobales' => $totalesGlobales,
        ];
    }

    /**
     * @param  array<string, array<string, mixed>>  $acumulado
     */
    private function acumularProductoConsolidado(
        array &$acumulado,
        string $productKey,
        string $producto,
        string $unidad,
        float $cantidad,
        float $totalSoles,
        string $divisa
    ): void {
        if (! isset($acumulado[$productKey])) {
            $acumulado[$productKey] = [
                'producto' => $producto,
                'unidad' => $unidad,
                'cantidad' => 0.0,
                'total_soles' => 0.0,
                'tiene_pen' => false,
                'tiene_usd' => false,
            ];
        }

        $acumulado[$productKey]['cantidad'] += $cantidad;
        $acumulado[$productKey]['total_soles'] += $totalSoles;
        if ($divisa === 'USD') {
            $acumulado[$productKey]['tiene_usd'] = true;
        } else {
            $acumulado[$productKey]['tiene_pen'] = true;
        }
    }

    /**
     * @param  array<string, array<string, mixed>>  $acumulado
     * @return array<int, array<string, mixed>>
     */
    private function finalizarProductosConsolidados(array $acumulado, float $tc): array
    {
        $lista = array_map(function (array $grupo) use ($tc): array {
            $cantidad = $grupo['cantidad'];
            $totalSoles = $grupo['total_soles'];
            $totalDolares = $totalSoles / $tc;
            $divisaLabel = match (true) {
                $grupo['tiene_pen'] && $grupo['tiene_usd'] => 'PEN / USD',
                $grupo['tiene_usd'] => 'USD',
                default => 'PEN',
            };

            return [
                'producto' => $grupo['producto'],
                'unidad' => $grupo['unidad'],
                'cantidad' => $cantidad,
                'precio_pen' => $cantidad > 0 ? $totalSoles / $cantidad : 0.0,
                'precio_usd' => $cantidad > 0 ? $totalDolares / $cantidad : 0.0,
                'divisa' => $divisaLabel,
                'total_soles' => $totalSoles,
                'total_dolares' => $totalDolares,
            ];
        }, array_values($acumulado));

        usort($lista, fn (array $a, array $b): int => strcasecmp($a['producto'], $b['producto']));

        return $lista;
    }
}
