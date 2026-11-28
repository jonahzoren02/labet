<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Projection extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'seller_id',
        'customer_id',
        'product_id',
        'anio_origen',
        'mes_origen',
        'anio_destino',
        'mes_destino',
        'cantidad_historica',
        'porcentaje_incremento',
        'cantidad_proyectada',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'anio_origen' => 'integer',
            'mes_origen' => 'integer',
            'anio_destino' => 'integer',
            'mes_destino' => 'integer',
            'cantidad_historica' => 'decimal:2',
            'porcentaje_incremento' => 'decimal:2',
            'cantidad_proyectada' => 'decimal:2',
        ];
    }

    /**
     * Vendedor que realizó la proyección.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Cliente al que se proyecta la venta.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Producto proyectado.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
