<?php

namespace App\Filament\Resources\Sellers;

use App\Filament\Resources\Sellers\Pages\CreateSeller;
use App\Filament\Resources\Sellers\Pages\EditSeller;
use App\Filament\Resources\Sellers\Pages\ListSellers;
use App\Filament\Resources\Sellers\Schemas\SellerForm;
use App\Filament\Resources\Sellers\Tables\SellersTable;
use App\Models\Seller;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class SellerResource extends Resource
{
    private static function currentUser(): ?User
    {
        /** @var User|null */
        return Auth::user();
    }

    public static function canViewAny(): bool
    {
        return self::currentUser()?->hasAnyRole(['admin', 'vendedor']) ?? false;
    }

    public static function canCreate(): bool
    {
        return self::currentUser()?->hasRole('admin') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return self::currentUser()?->hasRole('admin') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return self::currentUser()?->hasRole('admin') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return self::currentUser()?->hasRole('admin') ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (! self::currentUser()?->hasRole('admin')) {
            $query->where('id', self::currentUser()?->seller_id);
        }

        return $query;
    }
    
    protected static ?string $model = Seller::class;

    protected static ?string $modelLabel = 'Vendedor';

    protected static ?string $pluralModelLabel = 'Vendedores';

    protected static string|UnitEnum|null $navigationGroup = 'Ventas';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    public static function form(Schema $schema): Schema
    {
        return SellerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SellersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSellers::route('/'),
            'create' => CreateSeller::route('/create'),
            'edit' => EditSeller::route('/{record}/edit'),
        ];
    }
}
