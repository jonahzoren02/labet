<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('razon_social')
                    ->label('Razón Social')
                    ->required()
                    ->maxLength(255),
                TextInput::make('ruc')
                    ->label('RUC / Documento')
                    ->maxLength(20),
                TextInput::make('pais')
                    ->label('País')
                    ->required()
                    ->default('Perú'),
                TextInput::make('telefono')
                    ->label('Teléfono')
                    ->tel()
                    ->maxLength(50),
                Select::make('seller_id')
                    ->label('Vendedor Asignado')
                    ->relationship('seller', 'nombre')
                    ->searchable()
                    ->preload(),
                Select::make('estatus')
                    ->label('Estatus')
                    ->options([
                        'activo' => 'Activo',
                        'inactivo' => 'Inactivo',
                    ])
                    ->default('activo')
                    ->required(),
            ]);
    }
}
