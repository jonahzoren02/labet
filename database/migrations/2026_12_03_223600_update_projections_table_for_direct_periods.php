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
        Schema::table('projections', function (Blueprint $table) {
            $table->index('seller_id');
        });

        Schema::table('projections', function (Blueprint $table) {
            $table->dropUnique('projection_unique_period');
        });

        Schema::table('projections', function (Blueprint $table) {
            $table->dropColumn([
                'anio_origen',
                'mes_origen',
                'cantidad_historica',
                'porcentaje_incremento',
            ]);
        });

        Schema::table('projections', function (Blueprint $table) {
            $table->renameColumn('anio_destino', 'anio');
        });

        Schema::table('projections', function (Blueprint $table) {
            $table->renameColumn('mes_destino', 'mes');
        });

        Schema::table('projections', function (Blueprint $table) {
            $table->unique(
                ['seller_id', 'customer_id', 'product_id', 'anio', 'mes'],
                'projection_unique_period'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projections', function (Blueprint $table) {
            $table->dropUnique('projection_unique_period');
        });

        Schema::table('projections', function (Blueprint $table) {
            $table->renameColumn('anio', 'anio_destino');
        });

        Schema::table('projections', function (Blueprint $table) {
            $table->renameColumn('mes', 'mes_destino');
        });

        Schema::table('projections', function (Blueprint $table) {
            $table->unsignedSmallInteger('anio_origen')->default(0)->after('product_id');
            $table->unsignedTinyInteger('mes_origen')->default(1)->after('anio_origen');
            $table->decimal('cantidad_historica', 10, 2)->default(0)->after('mes_destino');
            $table->decimal('porcentaje_incremento', 6, 2)->default(0)->after('cantidad_historica');
        });

        Schema::table('projections', function (Blueprint $table) {
            $table->unique(
                ['seller_id', 'customer_id', 'product_id', 'anio_destino', 'mes_destino'],
                'projection_unique_period'
            );
        });
    }
};
