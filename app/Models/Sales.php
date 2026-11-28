<?php

namespace App\Models;

/**
 * Alias de compatibilidad para Sale.
 * Permite usar tanto Sales como Sale siguiendo las convenciones de Laravel.
 */
class Sales extends Sale
{
    // Hereda toda la lógica, relaciones, casts y fillable del modelo Sale.
}
