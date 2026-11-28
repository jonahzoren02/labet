<?php

namespace Tests\Feature;

use App\Filament\Pages\Proyeccion;
use App\Models\Customer;
use App\Models\Family;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProyeccionPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_proyeccion_page_loads_and_calculates_increments_correctly(): void
    {
        // 1. Crear Vendedor y Usuario vinculado
        $seller = Seller::create([
            'nombre' => 'Melissa Garriazo',
            'linea' => 'Aves & Cerdos',
        ]);

        $user = User::factory()->create([
            'name' => 'Melissa Garriazo',
            'email' => 'melissa@labet.test',
            'seller_id' => $seller->id,
        ]);

        // 2. Crear Cliente
        $customer = Customer::create([
            'razon_social' => 'Granja San Fernando',
            'ruc' => '20123456789',
            'pais' => 'Perú',
            'seller_id' => $seller->id,
            'estatus' => 'activo',
        ]);

        // 3. Crear Familia y Productos
        $family = Family::create(['detalle' => 'Antibióticos']);
        $product1 = Product::create([
            'codigo' => 'PROD-A',
            'detalle' => 'Amoxicilina 500mg',
            'umd' => 'KG',
            'price' => 50.00,
            'family_id' => $family->id,
        ]);
        $product2 = Product::create([
            'codigo' => 'PROD-B',
            'detalle' => 'Enrofloxacina 10%',
            'umd' => 'LT',
            'price' => 80.00,
            'family_id' => $family->id,
        ]);

        // 4. Crear Venta en Octubre 2026
        $sale = Sale::create([
            'comprobante' => 'F001-00100',
            'customer_id' => $customer->id,
            'seller_id' => $seller->id,
            'fecha' => '2026-10-15',
            'total' => 1000.00,
            'estado' => 'emitido',
            'estado_pago' => 'pagado',
        ]);

        $sale->products()->attach($product1->id, [
            'lote' => 'LOTE-1',
            'cantidad' => 100.00,
            'precio_unitario' => 50.00,
        ]);
        $sale->products()->attach($product2->id, [
            'lote' => 'LOTE-2',
            'cantidad' => 50.00,
            'precio_unitario' => 80.00,
        ]);

        // 5. Test Livewire Component Proyeccion
        Livewire::actingAs($user)
            ->test(Proyeccion::class)
            ->set('anio_origen', 2026)
            ->set('mes_origen', 10)
            ->set('customer_id', $customer->id)
            ->call('cargarProductosCliente')
            ->assertCount('items', 2)
            // Probar incremento masivo
            ->set('porcentaje_general', 20.0)
            ->call('aplicarIncrementoGeneral')
            // Guardar proyecciones
            ->call('guardar');

        // 6. Verificar en la base de datos que se crearon para Octubre 2027
        $this->assertDatabaseHas('projections', [
            'seller_id' => $seller->id,
            'customer_id' => $customer->id,
            'product_id' => $product1->id,
            'anio_origen' => 2026,
            'mes_origen' => 10,
            'anio_destino' => 2027,
            'mes_destino' => 10,
            'cantidad_historica' => 100.00,
            'porcentaje_incremento' => 20.00,
            'cantidad_proyectada' => 120.00,
        ]);

        $this->assertDatabaseHas('projections', [
            'seller_id' => $seller->id,
            'customer_id' => $customer->id,
            'product_id' => $product2->id,
            'anio_origen' => 2026,
            'mes_origen' => 10,
            'anio_destino' => 2027,
            'mes_destino' => 10,
            'cantidad_historica' => 50.00,
            'porcentaje_incremento' => 20.00,
            'cantidad_proyectada' => 60.00,
        ]);
    }
}
