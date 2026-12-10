<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On;

class TopPresentationsWidget extends TableWidget
{
    public string $unidadNegocio = 'Consolidado';

    public int $anio;

    protected static ?string $heading = 'Top Presentación';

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
        $this->resetTable();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(function (): Builder {
                return Product::query()
                    ->join('product_sales', 'products.id', '=', 'product_sales.product_id')
                    ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
                    ->join('sellers', 'sales.seller_id', '=', 'sellers.id')
                    ->whereYear('sales.fecha', $this->anio)
                    ->when($this->unidadNegocio !== 'Consolidado' && $this->unidadNegocio !== '', fn ($q) => $q->where('sellers.linea', $this->unidadNegocio))
                    ->selectRaw('products.id, products.detalle, products.umd, SUM(product_sales.cantidad) as total_cantidad')
                    ->groupBy('products.id', 'products.detalle', 'products.umd')
                    ->orderByDesc('total_cantidad')
                    ->limit(10);
            })
            ->columns([
                TextColumn::make('detalle')
                    ->label('PRESENTACIÓN')
                    ->formatStateUsing(fn ($state, Product $record): string => "{$state} ({$record->umd})")
                    ->limit(42),
            ])
            ->paginated(false);
    }
}
