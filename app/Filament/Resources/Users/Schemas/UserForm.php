<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Correo electrónico')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->label('Contraseña')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->maxLength(255),
                Select::make('role')
                    ->label('Rol')
                    ->options([
                        'admin' => 'Administrador',
                        'seller' => 'Vendedor',
                        'client' => 'Cliente',
                    ])
                    ->default('client')
                    ->required()
                    ->disabled(fn (): bool => ! self::isAdmin())
                    ->dehydrated(fn (): bool => self::isAdmin()),
                Select::make('seller_id')
                    ->label('Vendedor Asignado')
                    ->relationship('seller', 'nombre')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->disabled(fn (): bool => ! self::isAdmin())
                    ->dehydrated(fn (): bool => self::isAdmin()),
            ]);
    }

    private static function isAdmin(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user?->hasRole('admin') ?? false;
    }
}
