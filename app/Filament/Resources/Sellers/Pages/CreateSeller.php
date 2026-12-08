<?php

namespace App\Filament\Resources\Sellers\Pages;

use App\Filament\Resources\Sellers\SellerResource;
use App\Models\SellerGoal;
use Filament\Resources\Pages\CreateRecord;

class CreateSeller extends CreateRecord
{
    protected static string $resource = SellerResource::class;

    protected function afterCreate(): void
    {
        $meta = $this->data['meta_anual'] ?? null;

        if (filled($meta)) {
            SellerGoal::updateOrCreate(
                ['seller_id' => $this->record->id, 'anio' => now()->year],
                ['meta_anual' => $meta]
            );
        }
    }
}
