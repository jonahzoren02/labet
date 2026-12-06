<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Seller extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'linea',
    ];

    /**
     * Metas anuales asignadas al vendedor.
     */
    public function goals(): HasMany
    {
        return $this->hasMany(SellerGoal::class);
    }

    /**
     * Usuario de inicio de sesión vinculado al vendedor.
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    /**
     * Relación 1 a muchos: Un vendedor tiene muchos clientes.
     */
    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    /**
     * Relación 1 a muchos: Un vendedor tiene muchas ventas.
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Relación 1 a muchos: Un vendedor tiene muchas proyecciones.
     */
    public function projections(): HasMany
    {
        return $this->hasMany(Projection::class);
    }
}
