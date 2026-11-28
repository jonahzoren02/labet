<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'codigo',
        'detalle',
        'umd',
        'price',
        'family_id',
    ];

    /**
     * Relación muchos a 1: Un producto pertenece a una familia.
     */
    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    /**
     * Relación muchos a muchos: Un producto pertenece a muchas ventas.
     * Tabla pivote: product_sales con columnas pivote: id, lote, cantidad, precio_unitario.
     */
    public function sales(): BelongsToMany
    {
        return $this->belongsToMany(Sale::class, 'product_sales', 'product_id', 'sale_id')
            ->withPivot(['id', 'lote', 'cantidad', 'precio_unitario'])
            ->withTimestamps();
    }

    /**
     * Relación 1 a muchos con los registros pivote directos (útil para Filament Repeaters).
     */
    public function productSales(): HasMany
    {
        return $this->hasMany(ProductSale::class, 'product_id');
    }
}
