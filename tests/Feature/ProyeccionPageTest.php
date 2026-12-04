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

    public function test_proyeccion_shows_monthly_missing_labels_and_annual_goal_indicator(): void
    {
        $seller = Seller::create([
            'nombre' => 'Carlos Ruiz',
            'linea' => 'Ganadería',
            'meta_anual' => 500.00,
        ]);

        $user = User::factory()->create([
            'seller_id' => $seller->id,
            'role' => 'seller',
        ]);

        $customer1 = Customer::create([
            'razon_social' => 'Fundo Norte',
            'pais' => 'Perú',
            'seller_id' => $seller->id,
            'estatus' => 'activo',
        ]);

        $customer2 = Customer::create([
            'razon_social' => 'Establo Sur',
            'pais' => 'Perú',
            'seller_id' => $seller->id,
            'estatus' => 'activo',
        ]);

        $family = Family::create(['detalle' => 'Vitaminas']);
        $product = Product::create([
            'codigo' => 'VIT-1',
            'detalle' => 'Vitamina ADE',
            'umd' => 'LT',
            'price' => 40.00,
            'family_id' => $family->id,
        ]);

        $sale1 = Sale::create([
            'comprobante' => 'F001-00201',
            'customer_id' => $customer1->id,
            'seller_id' => $seller->id,
            'fecha' => '2026-03-10',
            'total' => 4000.00,
            'estado' => 'emitido',
            'estado_pago' => 'pagado',
        ]);
        $sale1->products()->attach($product->id, [
            'lote' => 'L1',
            'cantidad' => 100.00,
            'precio_unitario' => 40.00,
        ]);

        $sale2 = Sale::create([
            'comprobante' => 'F001-00202',
            'customer_id' => $customer2->id,
            'seller_id' => $seller->id,
            'fecha' => '2026-03-18',
            'total' => 8000.00,
            'estado' => 'emitido',
            'estado_pago' => 'pagado',
        ]);
        $sale2->products()->attach($product->id, [
            'lote' => 'L2',
            'cantidad' => 200.00,
            'precio_unitario' => 40.00,
        ]);

        $component = Livewire::actingAs($user)
            ->test(Proyeccion::class)
            ->set('anio_origen', 2026)
            ->call('seleccionarMes', 3);

        // Antes de guardar: faltan 2 clientes en Marzo, 0 proyectado de 500 de meta
        $estadoMarzo = $component->instance()->estadoProyeccionesMensual[3];
        $this->assertSame(2, $estadoMarzo['clientes_con_ventas']);
        $this->assertSame(0, $estadoMarzo['clientes_proyectados']);
        $this->assertSame(2, $estadoMarzo['clientes_faltantes']);
        $component->assertSee('2 faltantes');

        $resumenInicial = $component->instance()->resumenAnualMeta;
        $this->assertSame(300.0, $resumenInicial['total_historico']);
        $this->assertSame(0.0, $resumenInicial['total_proyectado']);
        $this->assertSame(500.0, $resumenInicial['meta_anual']);
        $this->assertSame(500.0, $resumenInicial['faltante_meta']);

        // Guardar proyección para customer1 (100 * 1.10 = 110)
        $component
            ->call('seleccionarCliente', $customer1->id)
            ->set('porcentaje_general', 10.0)
            ->call('aplicarIncrementoGeneral')
            ->call('guardar');

        $estadoMarzoDespuesUno = $component->instance()->estadoProyeccionesMensual[3];
        $this->assertSame(1, $estadoMarzoDespuesUno['clientes_proyectados']);
        $this->assertSame(1, $estadoMarzoDespuesUno['clientes_faltantes']);
        $component->assertSee('1 faltante');

        $resumenParcial = $component->instance()->resumenAnualMeta;
        $this->assertSame(110.0, $resumenParcial['total_proyectado']);
        $this->assertSame(390.0, $resumenParcial['faltante_meta']);

        // Guardar proyección para customer2 (200 * 1.10 = 220) -> total proyectado 330, faltante meta 170
        $component
            ->call('seleccionarCliente', $customer2->id)
            ->set('porcentaje_general', 10.0)
            ->call('aplicarIncrementoGeneral')
            ->call('guardar');

        $estadoMarzoFinal = $component->instance()->estadoProyeccionesMensual[3];
        $this->assertSame(2, $estadoMarzoFinal['clientes_proyectados']);
        $this->assertSame(0, $estadoMarzoFinal['clientes_faltantes']);
        $component->assertSee('Completo');

        $resumenFinal = $component->instance()->resumenAnualMeta;
        $this->assertSame(330.0, $resumenFinal['total_proyectado']);
        $this->assertSame(170.0, $resumenFinal['faltante_meta']);
    }

    public function test_proyeccion_includes_customer_with_sale_even_if_assigned_to_another_seller(): void
    {
        $seller = Seller::create([
            'nombre' => 'Vendedor Principal',
            'linea' => 'Aves',
        ]);

        $otherSeller = Seller::create([
            'nombre' => 'Otro Vendedor',
            'linea' => 'Cerdos',
        ]);

        $user = User::factory()->create([
            'seller_id' => $seller->id,
            'role' => 'seller',
        ]);

        // Cliente sin ventas en enero pero asignado a $seller
        Customer::create([
            'razon_social' => 'Cliente Sin Ventas',
            'pais' => 'Perú',
            'seller_id' => $seller->id,
            'estatus' => 'activo',
        ]);

        // Cliente asignado a $otherSeller pero con una venta hecha por $seller en enero
        $customerFromSale = Customer::create([
            'razon_social' => 'Cliente Con Venta Directa',
            'pais' => 'Perú',
            'seller_id' => $otherSeller->id,
            'estatus' => 'activo',
        ]);

        $family = Family::create(['detalle' => 'Probióticos']);
        $product = Product::create([
            'codigo' => 'PROB-1',
            'detalle' => 'Probiótico Plus',
            'umd' => 'KG',
            'price' => 30.00,
            'family_id' => $family->id,
        ]);

        $sale = Sale::create([
            'comprobante' => 'F001-00301',
            'customer_id' => $customerFromSale->id,
            'seller_id' => $seller->id,
            'fecha' => '2026-01-15',
            'total' => 600.00,
            'estado' => 'emitido',
            'estado_pago' => 'pagado',
        ]);
        $sale->products()->attach($product->id, [
            'lote' => 'L1',
            'cantidad' => 20.00,
            'precio_unitario' => 30.00,
        ]);

        $component = Livewire::actingAs($user)
            ->test(Proyeccion::class)
            ->set('anio_origen', 2026)
            ->call('seleccionarMes', 1);

        $this->assertSame($customerFromSale->id, $component->get('customer_id'));
        $this->assertCount(1, $component->instance()->items);
        $this->assertCount(1, $component->instance()->clientesFaltantesMesActual);
        $component->assertSee('Cliente Con Venta Directa');
    }
}
