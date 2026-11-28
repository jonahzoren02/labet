<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('codigo')
                    ->label('Código')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(50),
                TextInput::make('detalle')
                    ->label('Detalle / Nombre')
                    ->required()
                    ->maxLength(255),
                Select::make('family_id')
                    ->label('Familia')
                    ->relationship('family', 'detalle')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('umd')
                    ->label('U.M.D.')
                    ->placeholder('UND, CAJA, etc.')
                    ->required()
                    ->maxLength(20),
                TextInput::make('price')
                    ->label('Precio Referencial')
                    ->numeric()
                    ->prefix('S/ ')
                    ->default(0.0)
                    ->required(),
            ]);
    }
}
