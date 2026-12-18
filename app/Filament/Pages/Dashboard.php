<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Services\DashboardService;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Livewire\Attributes\Computed;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Dashboard';

    protected string $view = 'filament.pages.dashboard';

    public static function canAccess(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();
        return $user?->hasRole('admin') ?? false;
    }

    public function getHeading(): string
    {
        return '';
    }

    public string $unidadNegocio = 'Consolidado';

    public int $anio;

    public int $mes;

    public string $comparador = 'mes_anterior';

    public string $divisa = 'Consolidado';

    public float $tipoCambio = 3.75;

    public bool $mostrarTops = true;

    public function mount(): void
    {
        $years = $this->availableYears;
        $this->anio = $years[0] ?? (int) now()->year;
        $this->mes = (int) now()->month;
    }

    public function setUnidadNegocio(string $unit): void
    {
        $this->unidadNegocio = $unit;
        $this->dispatchGlobalFilters();
    }

    public function updatedAnio(): void
    {
        $this->dispatchGlobalFilters();
    }

    public function updatedMes(): void
    {
        $this->dispatchExecutiveFilters();
    }

    public function setComparador(string $comparador): void
    {
        $this->comparador = $comparador;
        $this->dispatchExecutiveFilters();
    }

    public function updatedDivisa(): void
    {
        $this->dispatchGlobalFilters();
    }

    public function updatedTipoCambio(): void
    {
        if ($this->tipoCambio <= 0) {
            $this->tipoCambio = 1.0;
        }

        $this->dispatchGlobalFilters();
    }

    #[Computed(persist: true)]
    public function availableCurrencies(): array
    {
        return app(DashboardService::class)->getAvailableCurrencies();
    }

    #[Computed(persist: true)]
    public function businessUnits(): array
    {
        return app(DashboardService::class)->getBusinessUnits();
    }

    #[Computed(persist: true)]
    public function availableYears(): array
    {
        return app(DashboardService::class)->getAvailableYears();
    }

    /**
     * @return array<int, string>
     */
    public function getMonths(): array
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

    private function dispatchGlobalFilters(): void
    {
        $this->dispatch(
            'dashboard-filters-updated',
            unidadNegocio: $this->unidadNegocio,
            anio: $this->anio,
            divisa: $this->divisa,
            tipoCambio: $this->tipoCambio,
        );

        $this->dispatchExecutiveFilters();
    }

    private function dispatchExecutiveFilters(): void
    {
        $this->dispatch(
            'executive-filters-updated',
            unidadNegocio: $this->unidadNegocio,
            anio: $this->anio,
            mes: $this->mes,
            comparador: $this->comparador,
            divisa: $this->divisa,
            tipoCambio: $this->tipoCambio,
        );
    }
}
