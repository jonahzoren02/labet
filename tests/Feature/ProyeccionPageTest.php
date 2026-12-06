<?php

namespace Tests\Feature;

use App\Filament\Pages\Proyeccion;
use App\Filament\Resources\Customers\CustomerResource;
use App\Models\Customer;
use App\Models\Family;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Seller;
use App\Models\SellerGoal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProyeccionPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_only_sees_own_data_and_customers_and_cannot_view_other_seller(): void
    {
        $seller1 = Seller::create(['nombre' => 'Vendedor Uno', 'linea' => 'Aves']);
        $seller2 = Seller::create(['nombre' => 'Vendedor Dos', 'linea' => 'Cerdos']);

        $user1 = User::factory()->create([
            'seller_id' => $seller1->id,
            'role' => 'seller',
        ]);

        $customer1 = Customer::create([
            'razon_social' => 'Cliente Propio',
            'pais' => 'Perú',
            'seller_id' => $seller1->id,
            'estatus' => 'activo',
        ]);

        $customer2 = Customer::create([
            'razon_social' => 'Cliente Ajeno',
            'pais' => 'Perú',
            'seller_id' => $seller2->id,
            'estatus' => 'activo',
        ]);

        $this->actingAs($user1);

        $this->assertTrue(CustomerResource::canView($customer1));
        $this->assertFalse(CustomerResource::canView($customer2));
        $this->assertFalse(CustomerResource::canEdit($customer2));

        $component = Livewire::test(Proyeccion::class)
            ->set('seller_id', $seller2->id);

        // El vendedor queda bloqueado en su propio seller_id aunque intente cambiarlo
        $this->assertSame($seller1->id, $component->get('seller_id'));
        $clientesIds = $component->instance()->clientes->pluck('id')->all();
        $this->assertContains($customer1->id, $clientesIds);
        $this->assertNotContains($customer2->id, $clientesIds);
    }

    public function test_admin_can_set_annual_goal_based_on_year_sales(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $seller = Seller::create(['nombre' => 'Melissa Garriazo', 'linea' => 'Aves']);
        $customer = Customer::create([
            'razon_social' => 'Granja Norte',
            'pais' => 'Perú',
            'seller_id' => $seller->id,
            'estatus' => 'activo',
        ]);

        $family = Family::create(['detalle' => 'Antibióticos']);
        $product = Product::create([
            'codigo' => 'PROD-1',
            'detalle' => 'Amoxicilina',
            'umd' => 'KG',
            'price' => 50.00,
            'family_id' => $family->id,
        ]);

        $sale = Sale::create([
            'comprobante' => 'F001-00010',
            'customer_id' => $customer->id,
            'seller_id' => $seller->id,
            'fecha' => '2026-05-10',
            'total' => 5000.00,
            'estado' => 'emitido',
            'estado_pago' => 'pagado',
        ]);
        $sale->products()->attach($product->id, [
            'lote' => 'L1',
            'cantidad' => 250.00,
            'precio_unitario' => 20.00,
        ]);

        $component = Livewire::actingAs($admin)
            ->test(Proyeccion::class)
            ->set('seller_id', $seller->id)
            ->set('anio', 2026);

        $this->assertSame(250.0, $component->instance()->resumenAnualMeta['total_vendido_anio']);

        $component
            ->set('meta_anual_input', 400.0)
            ->call('guardarMetaAnual');

        $this->assertDatabaseHas('seller_goals', [
            'seller_id' => $seller->id,
            'anio' => 2026,
            'meta_anual' => 400.00,
        ]);

        $this->assertSame(400.0, $component->instance()->resumenAnualMeta['meta_anual']);
        $this->assertSame(400.0, $component->instance()->resumenAnualMeta['faltante_meta']);
    }

    public function test_seller_can_create_customer_add_any_product_and_see_realtime_progress(): void
    {
        $seller = Seller::create(['nombre' => 'Carlos Ruiz', 'linea' => 'Ganadería']);
        $user = User::factory()->create([
            'seller_id' => $seller->id,
            'role' => 'seller',
        ]);

        SellerGoal::create([
            'seller_id' => $seller->id,
            'anio' => 2027,
            'meta_anual' => 500.00,
        ]);

        $family = Family::create(['detalle' => 'Vitaminas']);
        $product1 = Product::create([
            'codigo' => 'VIT-1',
            'detalle' => 'Vitamina ADE',
            'umd' => 'LT',
            'price' => 40.00,
            'family_id' => $family->id,
        ]);
        $product2 = Product::create([
            'codigo' => 'MIN-1',
            'detalle' => 'Minerales',
            'umd' => 'KG',
            'price' => 25.00,
            'family_id' => $family->id,
        ]);

        // Incluso sin ventas previas ni clientes iniciales, el vendedor puede crear cliente y proyectar
        $component = Livewire::actingAs($user)
            ->test(Proyeccion::class)
            ->set('anio', 2027)
            ->call('seleccionarMes', 4)
            ->call('abrirModalNuevoCliente')
            ->set('nuevo_cliente_razon_social', 'Establo Nuevo SAC')
            ->set('nuevo_cliente_ruc', '20987654321')
            ->set('nuevo_cliente_pais', 'Perú')
            ->call('crearClienteRapido');

        $this->assertDatabaseHas('customers', [
            'razon_social' => 'Establo Nuevo SAC',
            'seller_id' => $seller->id,
        ]);

        // Agregar dos productos del catálogo
        $component
            ->set('nuevo_producto_id', $product1->id)
            ->set('nueva_cantidad_proyectada', 120.0)
            ->call('agregarProducto')
            ->set('nuevo_producto_id', $product2->id)
            ->set('nueva_cantidad_proyectada', 80.0)
            ->call('agregarProducto')
            ->assertCount('items', 2);

        // El indicador en tiempo real refleja 200 antes de guardar
        $resumenEnVivo = $component->instance()->resumenAnualMeta;
        $this->assertSame(200.0, $resumenEnVivo['total_proyectado_tiempo_real']);
        $this->assertSame(300.0, $resumenEnVivo['faltante_meta']);
        $this->assertSame(40.0, $resumenEnVivo['porcentaje_avance']);

        // Guardar y verificar BD y resumen mensual
        $component->call('guardar');

        $this->assertDatabaseHas('projections', [
            'seller_id' => $seller->id,
            'product_id' => $product1->id,
            'anio' => 2027,
            'mes' => 4,
            'cantidad_proyectada' => 120.00,
        ]);

        $resumenAbril = $component->instance()->resumenMensual[4];
        $this->assertSame(2, $resumenAbril['productos_count']);
        $this->assertSame(1, $resumenAbril['clientes_count']);
        $this->assertSame(200.0, $resumenAbril['cantidad_proyectada']);

        // Quitar un producto y verificar actualización
        $component->call('quitarProducto', 1)->assertCount('items', 1);
        $this->assertSame(120.0, $component->instance()->resumenMensual[4]['cantidad_proyectada']);
    }
}
