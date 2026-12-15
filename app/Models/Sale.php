<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla asociada al modelo.
     */
    protected $table = 'sales';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'comprobante',
        'customer_id',
        'seller_id',
        'fecha',
        'total',
        'guia_remision',
        'estado',
        'estado_pago',
        'condicion',
        'divisa',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'total' => 'decimal:2',
        ];
    }

    /**
     * Relación muchos a 1: Una venta pertenece a un cliente.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relación muchos a 1: Una venta pertenece a un vendedor.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Relación muchos a muchos: Una venta incluye muchos productos.
     * Tabla pivote: product_sales con columnas pivote: id, lote, cantidad, total.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_sales', 'sale_id', 'product_id')
            ->withPivot(['id', 'lote', 'cantidad', 'total'])
            ->withTimestamps();
    }

    /**
     * Relación 1 a muchos directa con los ítems vendidos (ideal para Filament Repeater).
     */
    public function productSales(): HasMany
    {
        return $this->hasMany(ProductSale::class, 'sale_id');
    }
}
