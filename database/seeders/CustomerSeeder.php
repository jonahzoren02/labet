<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Seller;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'razon_social' => 'SIN DATOS',
            'ruc' => 'SIN DATOS',
            'pais' => 'ERROR',
            'seller_id' => null,
            'estatus' => 'ERROR',
        ]);

        $archivo = database_path('data/customers.csv');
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

                $nameSeller = trim($datos[4]);
                $seller = Seller::firstWhere('nombre', $nameSeller);

                Customer::create([
                    'razon_social' => trim($datos[0]),
                    'ruc' => trim($datos[1]),
                    'pais' => trim($datos[2]) ? trim($datos[2]) : 'PERU',
                    'telefono' => trim($datos[3]) ? trim($datos[3]) : '',
                    'seller_id' => $seller->id,
                    'estatus' => trim($datos[5]) ? trim($datos[5]) : 'ACTIVO',
                ]);
            }
            fclose($gestor);
        }
    }
}
