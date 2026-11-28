<?php

namespace App\Filament\Resources\Sales\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('comprobante')
                    ->label('N° Comprobante')
                    ->required()
                    ->maxLength(100),
                DatePicker::make('fecha')
                    ->label('Fecha')
                    ->default(now())
                    ->required(),
                Select::make('customer_id')
                    ->label('Cliente')
                    ->relationship('customer', 'razon_social')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('seller_id')
                    ->label('Vendedor')
                    ->relationship('seller', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('total')
                    ->label('Total Venta')
                    ->numeric()
                    ->prefix('S/ ')
                    ->default(0.0)
                    ->required(),
                TextInput::make('guia_remision')
                    ->label('Guía de Remisión')
                    ->maxLength(100),
                Select::make('estado')
                    ->label('Estado')
                    ->options([
                        'emitido' => 'Emitido',
                        'entregado' => 'Entregado',
                        'anulado' => 'Anulado',
                    ])
                    ->default('emitido')
                    ->required(),
                Select::make('estado_pago')
                    ->label('Estado de Pago')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'pagado' => 'Pagado',
                    ])
                    ->default('pendiente')
                    ->required(),
                Repeater::make('productSales')
                    ->relationship('productSales')
                    ->label('Detalle de Productos')
                    ->schema([
                        Select::make('product_id')
                            ->label('Producto')
                            ->relationship('product', 'detalle')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('lote')
                            ->label('Lote')
                            ->default('SIN LOTE'),
                        TextInput::make('cantidad')
                            ->label('Cantidad')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        TextInput::make('precio_unitario')
                            ->label('Precio Unitario')
                            ->numeric()
                            ->prefix('S/ ')
                            ->default(0.0)
                            ->required(),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }
}
