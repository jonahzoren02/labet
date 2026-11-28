<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductSale;
use App\Models\Sale;
use App\Models\Seller;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $archivo = database_path('data/sales.csv');
        if (! file_exists($archivo)) {
            $this->command->error("El archivo $archivo no existe.");

            return;
        }

        $fila = 0;
        if (($gestor = fopen($archivo, 'r')) !== false) {
            // Detectar automáticamente delimitador (punto y coma ';' o coma ',')
            $primeraLinea = fgets($gestor);
            $delimitador = str_contains($primeraLinea, ';') ? ';' : ',';
            rewind($gestor);

            while (($datos = fgetcsv($gestor, 1000, $delimitador)) !== false) {
                $fila++;
                // Omitir cabecera o filas vacías
                if ($fila === 1 || empty($datos[0])) {
                    continue;
                }

                // Obtener customer y seller
                $rucCustomer = trim($datos[1]);
                $nameSeller = trim($datos[2]);
                if ($rucCustomer == '-') {
                    $rucCustomer = 'SIN DATOS';
                }
                dump($rucCustomer);
                $customer = Customer::firstOrCreate([
                    'ruc' => $rucCustomer,
                ], [
                    'razon_social' => 'SIN DATOS',
                    'telefono' => '',
                    'pais' => 'ERROR',
                    'seller_id' => 29,
                    'estatus' => 'ERROR',
                ]);
                $seller = Seller::firstWhere('nombre', $nameSeller);

                // Crear venta
                $sale = Sale::firstOrCreate([
                    'comprobante' => trim($datos[0]),
                ], [
                    'customer_id' => $customer->id,
                    'seller_id' => $seller->id,
                    'fecha' => trim($datos[3]) ? trim($datos[3]) : null,
                    'total' => $datos[4] ? $datos[4] : 0,
                    'guia_remision' => trim($datos[5]),
                    'estado' => trim($datos[6]),
                    'estado_pago' => trim($datos[7]),
                ]);

                // Obtener productos por comprobante
                $codProduct = trim($datos[8]);
                // dump($codProduct);
                $product = Product::firstOrCreate([
                    'codigo' => $codProduct,
                ], [
                    'detalle' => trim($datos[9]),
                    'umd' => trim($datos[10]),
                    'price' => 0,
                    'family_id' => 1,
                ]);

                // Crear detalle de la venta
                /* $detalle = ProductSale::firstOrCreate([
                    'sale_id' => $sale->id,
                    'product_id' => $producto->id,
                ],[
                    'cantidad' => trim($datos[9]),
                    'precio' => trim($datos[10]),
                ]); */
                ProductSale::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'lote' => trim($datos[12]),
                    'cantidad' => trim($datos[13]),
                    'precio_unitario' => 0,
                ]);
            }
            fclose($gestor);
        }
    }
}
