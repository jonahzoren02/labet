<?php

namespace App\Filament\Resources\Sellers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SellersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->label('Vendedor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('linea')
                    ->label('Línea')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('meta_anual')
                    ->label('Meta Anual')
                    ->numeric(2)
                    ->sortable(),
                TextColumn::make('customers_count')
                    ->counts('customers')
                    ->label('Clientes')
                    ->sortable(),
                TextColumn::make('sales_count')
                    ->counts('sales')
                    ->label('Ventas')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
