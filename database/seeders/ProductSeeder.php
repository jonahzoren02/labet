<?php

namespace Database\Seeders;

use App\Models\Family;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $archivo = database_path('data/products.csv');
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

                $nameFamily = trim($datos[4]);
                $family = Family::firstOrCreate([
                    'detalle' => $nameFamily,
                ]);

                Product::firstOrCreate([
                    'codigo' => trim($datos[0]),
                ],
                    [
                        'detalle' => trim($datos[1]) ? trim($datos[1]) : 'ERROR',
                        'umd' => trim($datos[2]) ? trim($datos[2]) : 'ERROR',
                        'price' => trim($datos[3]) ? trim($datos[3]) : 0,
                        'family_id' => $family->id,
                    ]);
            }
            fclose($gestor);
        }
    }
}
