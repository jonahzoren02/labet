<?php

declare(strict_types=1);

namespace App\Filament\Resources\Sales\Schemas;

use App\Models\Product;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class SaleForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $isAdmin = $user instanceof User && $user->hasRole('admin');
        $sellerId = $user instanceof User ? $user->seller_id : null;

        return $schema
            ->components([
                Select::make('customer_id')
                    ->label('Cliente')
                    ->relationship(
                        name: 'customer',
                        titleAttribute: 'razon_social',
                        modifyQueryUsing: fn (Builder $query): Builder => $isAdmin
                            ? $query
                            : $query->where('seller_id', $sellerId),
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('seller_id')
                    ->label('Vendedor')
                    ->relationship(
                        name: 'seller',
                        titleAttribute: 'nombre',
                        modifyQueryUsing: fn (Builder $query): Builder => $isAdmin
                            ? $query
                            : $query->where('id', $sellerId),
                    )
                    ->default($isAdmin ? null : $sellerId)
                    ->disabled(! $isAdmin)
                    ->dehydrated()
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('comprobante')
                    ->label('Comprobante')
                    ->default('SIN COMPROBANTE'),
                DatePicker::make('fecha')
                    ->label('Fecha')
                    ->default(now()),
                TextInput::make('total')
                    ->label('Total')
                    ->numeric()
                    ->default(0.0)
                    ->dehydrateStateUsing(fn ($state): float => (float) ($state ?? 0)),
                TextInput::make('guia_remision')
                    ->label('Guía de remisión')
                    ->default('SIN GUIA')
                    ->dehydrateStateUsing(fn (?string $state): string => filled($state) ? $state : 'SIN GUIA'),
                TextInput::make('estado')
                    ->label('Estado')
                    ->default('SIN ESTADO')
                    ->dehydrateStateUsing(fn (?string $state): string => filled($state) ? $state : 'SIN ESTADO'),
                TextInput::make('estado_pago')
                    ->label('Estado de pago')
                    ->default('SIN ESTADO')
                    ->dehydrateStateUsing(fn (?string $state): string => filled($state) ? $state : 'SIN ESTADO'),
                TextInput::make('condicion')
                    ->label('Condición'),
                TextInput::make('divisa')
                    ->label('Divisa'),
                Repeater::make('productSales')
                    ->label('Productos')
                    ->relationship('productSales')
                    ->defaultItems(1)
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set): void {
                        self::updateSaleTotal($get('productSales') ?? [], $set);
                    })
                    ->schema([
                        Select::make('product_id')
                            ->label('Producto')
                            ->relationship('product', 'detalle')
                            ->searchable(['codigo','detalle'])
                            ->optionsLimit(30)
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set): void {
                                self::updatePrecioUnitario($get, $set);
                                self::updateItemTotal($get, $set);
                            })
                            ->columnSpan(2),
                        TextInput::make('lote')
                            ->label('Lote')
                            ->default('SIN LOTE')
                            ->dehydrateStateUsing(fn (?string $state): string => filled($state) ? trim($state) : 'SIN LOTE'),
                        TextInput::make('precio_unitario')
                            ->label('P.U.')
                            ->disabled(),
                        TextInput::make('cantidad')
                            ->label('Cantidad')
                            ->numeric()
                            ->default(1)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateItemTotal($get, $set)),
                        TextInput::make('total')
                            ->label('Total')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set): void {
                                self::updateSaleTotal($get('../../productSales') ?? [], $set, '../../total');
                            }),
                    ])
                    ->columns(6)
                    ->columnSpanFull(),
            ]);
    }

    private static function updatePrecioUnitario(Get $get, Set $set): void
    {
        $productId = $get('product_id');
        $precio = (float) (Product::whereKey($productId)->value('precio_unitario') ?? 0);
        $set('precio_unitario', $precio);
    }

    private static function updateItemTotal(Get $get, Set $set): void
    {
        $productId = $get('product_id');
        $cantidad = (float) ($get('cantidad') ?? 0);

        if ($productId) {
            $precio = (float) (Product::whereKey($productId)->value('precio_unitario') ?? 0);
            $set('total', round($cantidad * $precio, 2));
        }

        self::updateSaleTotal($get('../../productSales') ?? [], $set, '../../total');
    }

    /**
     * @param  array<int|string, array<string, mixed>>  $items
     */
    private static function updateSaleTotal(array $items, Set $set, string $target = 'total'): void
    {
        $sum = collect($items)->sum(fn (array $item): float => (float) ($item['total'] ?? 0));
        $set($target, round($sum, 2));
    }
}
