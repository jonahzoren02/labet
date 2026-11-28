<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('sellers')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->unsignedSmallInteger('anio_origen');
            $table->unsignedTinyInteger('mes_origen');
            $table->unsignedSmallInteger('anio_destino');
            $table->unsignedTinyInteger('mes_destino');
            $table->decimal('cantidad_historica', 10, 2)->default(0);
            $table->decimal('porcentaje_incremento', 6, 2)->default(0);
            $table->decimal('cantidad_proyectada', 10, 2)->default(0);
            $table->timestamps();

            $table->unique(
                ['seller_id', 'customer_id', 'product_id', 'anio_destino', 'mes_destino'],
                'projection_unique_period'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projections');
    }
};
