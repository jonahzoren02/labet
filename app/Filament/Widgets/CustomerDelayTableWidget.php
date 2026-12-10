<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Customer;
use Carbon\Carbon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On;

class CustomerDelayTableWidget extends TableWidget
{
    public string $unidadNegocio = 'Consolidado';

    public int $anio;

    protected static ?string $heading = 'Seguimiento de Partners';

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
        $this->resetTable();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(function (): Builder {
                return Customer::query()
                    ->join('sales', 'customers.id', '=', 'sales.customer_id')
                    ->join('sellers', 'sales.seller_id', '=', 'sellers.id')
                    ->whereYear('sales.fecha', $this->anio)
                    ->when($this->unidadNegocio !== 'Consolidado' && $this->unidadNegocio !== '', fn ($q) => $q->where('sellers.linea', $this->unidadNegocio))
                    ->selectRaw('
                        customers.id,
                        customers.razon_social,
                        COUNT(sales.id) as compras,
                        MAX(sales.fecha) as ultima_compra,
                        ROUND(DATEDIFF(MAX(sales.fecha), MIN(sales.fecha)) / COUNT(sales.id)) as ratio,
                        DATEDIFF(CURDATE(), MAX(sales.fecha)) as retraso
                    ')
                    ->groupBy('customers.id', 'customers.razon_social')
                    ->orderByDesc('retraso');
            })
            ->columns([
                TextColumn::make('razon_social')
                    ->label('PARTNER')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('ratio')
                    ->label('RATIO')
                    ->alignCenter()
                    ->formatStateUsing(fn ($state): string => ((int) $state) . ' días'),
                TextColumn::make('compras')
                    ->label('COMPRAS')
                    ->alignCenter(),
                TextColumn::make('ultima_compra')
                    ->label('ULTIMA')
                    ->alignCenter()
                    ->formatStateUsing(fn ($state): string => $this->formatSpanishDate($state)),
                TextColumn::make('proxima')
                    ->label('PROXIMA')
                    ->alignCenter()
                    ->state(function ($record): string {
                        if (! $record->ultima_compra) {
                            return '-';
                        }
                        $nextDate = Carbon::parse($record->ultima_compra)->addDays((int) $record->ratio);
                        return $this->formatSpanishDate($nextDate);
                    }),
                TextColumn::make('retraso')
                    ->label('RETRASO')
                    ->alignEnd()
                    ->badge()
                    ->color(fn ($state): string => (int) $state > 90 ? 'danger' : ((int) $state > 30 ? 'warning' : 'success')),
            ])
            ->defaultPaginationPageOption(10);
    }

    private function formatSpanishDate(mixed $date): string
    {
        if (! $date) {
            return '-';
        }

        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
        $carbon->locale('es');

        $day = $carbon->format('d');
        $month = ucfirst(rtrim($carbon->translatedFormat('M'), '.'));
        $year = $carbon->format('Y');

        return "{$day}/{$month}/{$year}";
    }
}
