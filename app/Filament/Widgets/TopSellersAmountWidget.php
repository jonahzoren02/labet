<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Seller;
use App\Services\DashboardService;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On;

class TopSellersAmountWidget extends TableWidget
{
    public string $unidadNegocio = 'Consolidado';

    public int $anio;

    public string $divisa = 'Consolidado';

    public float $tipoCambio = 3.75;

    protected static ?string $heading = 'Top Vendedores (S/)';

    protected static bool $isDiscovered = false;

    protected ?string $pollingInterval = null;

    public function mount(): void
    {
        $this->anio ??= (int) now()->year;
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
        $this->resetTable();
    }

    public function table(Table $table): Table
    {
        $service = app(DashboardService::class);
        $symbol = $service->getCurrencySymbol($this->divisa);
        $symbolLabel = trim($symbol);
        $amountExpr = $service->getSalesAmountExpression($this->divisa, $this->tipoCambio);

        return $table
            ->heading("Top Vendedores ({$symbolLabel})")
            ->query(function () use ($service, $amountExpr): Builder {
                $query = Seller::query()
                    ->join('sales', 'sellers.id', '=', 'sales.seller_id')
                    ->whereYear('sales.fecha', $this->anio)
                    ->when($this->unidadNegocio !== 'Consolidado' && $this->unidadNegocio !== '', fn ($q) => $q->where('sellers.linea', $this->unidadNegocio));

                $service->applyCurrencyFilter($query, $this->divisa);

                return $query
                    ->selectRaw("sellers.id, sellers.nombre, {$amountExpr} as vv_total")
                    ->groupBy('sellers.id', 'sellers.nombre')
                    ->orderByDesc('vv_total')
                    ->limit(10);
            })
            ->columns([
                TextColumn::make('nombre')
                    ->label('VENDEDOR'),
                TextColumn::make('vv_total')
                    ->label('VV_TOTAL')
                    ->alignEnd()
                    ->formatStateUsing(function ($state) use ($symbol): string { return $symbol . number_format((float) $state, 0, '.', ',');}),
            ])
            ->paginated(false);
    }
}
