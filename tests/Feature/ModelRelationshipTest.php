<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Family;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Sales;
use App\Models\Seller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_models_and_relationships_work_correctly(): void
    {
        // 1. Seller
        $seller = Seller::create([
            'nombre' => 'Carlos Vendedor',
            'linea' => 'Farmacia',
        ]);
        $this->assertDatabaseHas('sellers', ['nombre' => 'Carlos Vendedor']);

        // 2. Customer
        $customer = Customer::create([
            'razon_social' => 'Botica Central',
            'ruc' => '20123456789',
            'pais' => 'Perú',
            'telefono' => '999888777',
            'seller_id' => $seller->id,
            'estatus' => 'activo',
        ]);
        $this->assertEquals($seller->id, $customer->seller->id);
        $this->assertTrue($seller->customers->contains($customer));

        // 3. Family & Product
        $family = Family::create(['detalle' => 'Analgésicos']);
        $product = Product::create([
            'codigo' => 'PROD-001',
            'detalle' => 'Paracetamol 500mg',
            'umd' => 'BLISTER',
            'price' => 12.05,
            'family_id' => $family->id,
        ]);
        $this->assertEquals($family->id, $product->family->id);
        $this->assertTrue($family->products->contains($product));

        // 4. Sale
        $sale = Sale::create([
            'comprobante' => 'F001-000001',
            'customer_id' => $customer->id,
            'seller_id' => $seller->id,
            'fecha' => '2026-11-26',
            'total' => 120.50,
            'guia_remision' => 'T001-0001',
            'estado' => 'emitido',
            'estado_pago' => 'pagado',
        ]);
        $this->assertEquals($customer->id, $sale->customer->id);
        $this->assertEquals($seller->id, $sale->seller->id);
        $this->assertTrue($customer->sales->contains($sale));
        $this->assertTrue($seller->sales->contains($sale));

        // 5. Product - Sale (BelongsToMany / Pivot product_sales)
        $sale->products()->attach($product->id, [
            'lote' => 'LOTE-2026',
            'cantidad' => 10,
            'precio_unitario' => 12.05,
        ]);

        $this->assertCount(1, $sale->products);
        $this->assertEquals(10, $sale->products->first()->pivot->cantidad);
        $this->assertEquals(12.05, $sale->products->first()->pivot->precio_unitario);

        $this->assertCount(1, $product->sales);
        $this->assertEquals($sale->id, $product->sales->first()->id);

        // 6. Direct pivot model & HasMany relations
        $this->assertCount(1, $sale->productSales);
        $this->assertEquals($product->id, $sale->productSales->first()->product->id);

        // 7. Sales alias class
        $this->assertInstanceOf(Sale::class, new Sales);
    }
}
