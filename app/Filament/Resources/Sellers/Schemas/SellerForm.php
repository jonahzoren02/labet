<?php

namespace App\Filament\Resources\Sellers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SellerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->label('Nombre Completo')
                    ->required()
                    ->maxLength(255),
                TextInput::make('linea')
                    ->label('Línea Comercial')
                    ->required()
                    ->default('SIN LINEA')
                    ->maxLength(255),
                TextInput::make('meta_anual')
                    ->label('Meta Anual (' . now()->year . ')')
                    ->numeric()
                    ->minValue(0)
                    ->prefix('S/')
                    ->nullable()
                    ->helperText('Opcional. Puede dejarse vacío para vendedores nuevos.'),
            ]);
    }
}
