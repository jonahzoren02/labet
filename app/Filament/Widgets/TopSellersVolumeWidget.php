<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Seller;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On;

class TopSellersVolumeWidget extends TableWidget
{
    public string $unidadNegocio = 'Consolidado';

    public int $anio;

    protected static ?string $heading = 'Top Vendedores';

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
                return Seller::query()
                    ->join('sales', 'sellers.id', '=', 'sales.seller_id')
                    ->join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
                    ->whereYear('sales.fecha', $this->anio)
                    ->when($this->unidadNegocio !== 'Consolidado' && $this->unidadNegocio !== '', fn ($q) => $q->where('sellers.linea', $this->unidadNegocio))
                    ->selectRaw('sellers.id, sellers.nombre, SUM(product_sales.cantidad) as total_cantidad')
                    ->groupBy('sellers.id', 'sellers.nombre')
                    ->orderByDesc('total_cantidad')
                    ->limit(10);
            })
            ->columns([
                TextColumn::make('nombre')
                    ->label('VENDEDOR')
                    ->searchable(false)
                    ->sortable(false),
                TextColumn::make('total_cantidad')
                    ->label('CANTIDAD')
                    ->alignEnd()
                    ->formatStateUsing(fn ($state): string => number_format((float) $state, 0, '.', ',') . ' und'),
            ])
            ->paginated(false);
    }
}
