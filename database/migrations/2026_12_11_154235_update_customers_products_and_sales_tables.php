<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table): void {
            $table->string('zona')->nullable()->after('pais');
        });

        Schema::table('product_sales', function (Blueprint $table): void {
            $table->dropColumn('precio_unitario');
            $table->float('total')->default(0)->after('cantidad');
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->renameColumn('price', 'precio_unitario');
        });

        Schema::table('sales', function (Blueprint $table): void {
            $table->string('condicion')->nullable()->after('estado_pago');
            $table->string('divisa')->nullable()->after('condicion');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table): void {
            $table->dropColumn(['condicion', 'divisa']);
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->renameColumn('precio_unitario', 'price');
        });

        Schema::table('product_sales', function (Blueprint $table): void {
            $table->dropColumn('total');
            $table->decimal('precio_unitario', 10, 2)->default(0)->after('cantidad');
        });

        Schema::table('customers', function (Blueprint $table): void {
            $table->dropColumn('zona');
        });
    }
};
