<?php

namespace App\Filament\Resources\Sellers\Pages;

use App\Filament\Pages\Proyeccion;
use App\Filament\Resources\Sellers\SellerResource;
use App\Models\SellerGoal;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSeller extends EditRecord
{
    protected static string $resource = SellerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            Action::make('proyeccion')
                ->label('Proyecciones')
                ->color('info')
                ->icon('heroicon-o-chart-bar')
                ->url(Proyeccion::getUrl(['seller' => $this->record->id])),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['meta_anual'] = $this->record->goals()
            ->where('anio', now()->year)
            ->value('meta_anual');

        return $data;
    }

    protected function afterSave(): void
    {
        $meta = $this->data['meta_anual'] ?? null;

        if (filled($meta)) {
            SellerGoal::updateOrCreate(
                ['seller_id' => $this->record->id, 'anio' => now()->year],
                ['meta_anual' => $meta]
            );
        } else {
            $this->record->goals()->where('anio', now()->year)->delete();
        }
    }
}
