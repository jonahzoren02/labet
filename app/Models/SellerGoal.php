<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerGoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'anio',
        'meta_anual',
    ];

    protected function casts(): array
    {
        return [
            'anio' => 'integer',
            'meta_anual' => 'decimal:2',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
}
