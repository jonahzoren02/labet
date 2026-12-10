<?php

namespace App\Filament\Resources\Sellers\Tables;

use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class SellersTable
{
    public static function configure(Table $table): Table
    {
        $anio = now()->year;
        $mes = now()->month;
        $mesName = now()->monthName;

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withSum(['goals as meta_anual_actual' => fn (Builder $q) => $q->where('anio', $anio)], 'meta_anual')
                ->withSum(['sales as ventas_mes_actual' => fn (Builder $q) => $q->whereYear('fecha', $anio)->whereMonth('fecha', $mes)], 'total')
                ->withSum(['sales as ventas_anio_actual' => fn (Builder $q) => $q->whereYear('fecha', $anio)], 'total')
                ->withSum(['projections as proyeccion_mes_actual' => fn (Builder $q) => $q->where('anio', $anio)->where('mes', $mes)], 'cantidad_proyectada')
            )
            ->columns([
                TextColumn::make('nombre')
                    ->label('Vendedor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('linea')
                    ->label('Línea')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('meta_anual_actual')
                    ->label("Meta Anual")
                    ->formatStateUsing(fn ($state): string => (float) $state > 0 ? 'S/ ' . number_format((float) $state, 2) : 'Sin meta')
                    ->sortable()
                    ->visible(function (): bool {
                        $user = Auth::user();
                        return $user instanceof User && $user->hasRole('admin');
                    }),
                TextColumn::make('avance_mes')
                    ->label('Proy. - ' . $mesName)
                    ->getStateUsing(fn($record): string => self::formatProgress(
                        (float) ($record->ventas_mes_actual ?? 0),
                        (float) ($record->proyeccion_mes_actual ?? 0),
                        'Sin proy.'
                    ))
                    ->badge()
                    ->color(fn ($record): string => self::progressColor(
                        (float) ($record->ventas_mes_actual ?? 0),
                        (float) ($record->proyeccion_mes_actual ?? 0)
                    ))
                    ->visible(function (): bool {
                        $user = Auth::user();
                        return $user instanceof User && $user->hasRole('admin');
                    }),
                TextColumn::make('avance_anual')
                    ->label('Proy. Anual')
                    ->getStateUsing(fn ($record): string => self::formatProgress(
                        (float) ($record->ventas_anio_actual ?? 0),
                        (float) ($record->meta_anual_actual ?? 0),
                        'Sin meta'
                    ))
                    ->badge()
                    ->color(fn ($record): string => self::progressColor(
                        (float) ($record->ventas_anio_actual ?? 0),
                        (float) ($record->meta_anual_actual ?? 0)
                    ))
                    ->visible(function (): bool {
                        $user = Auth::user();
                        return $user instanceof User && $user->hasRole('admin');
                    }),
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

    private static function formatProgress(float $actual, float $target, string $emptyLabel): string
    {
        $amount = 'S/ ' . number_format($actual, 2);

        if ($target <= 0) {
            return "{$amount} ({$emptyLabel})";
        }

        $pct = number_format(($actual / $target) * 100, 1);

        return "{$amount} ({$pct}%)";
    }

    private static function progressColor(float $actual, float $target): string
    {
        if ($target <= 0) {
            return 'gray';
        }

        $pct = ($actual / $target) * 100;

        return match (true) {
            $pct >= 100 => 'success',
            $pct >= 70 => 'warning',
            default => 'danger',
        };
    }
}
