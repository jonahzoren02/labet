<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'razon_social',
        'ruc',
        'pais',
        'zona',
        'telefono',
        'seller_id',
        'estatus',
    ];

    /**
     * Relación muchos a 1: Un cliente pertenece a un vendedor asignado.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Relación 1 a muchos: Un cliente tiene muchas ventas.
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
