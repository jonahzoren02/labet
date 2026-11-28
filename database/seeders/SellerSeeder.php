<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    public function run(): void
    {
        $archivo = database_path('data/sellers.csv');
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

                Seller::firstOrCreate([
                    'nombre' => trim($datos[0]),
                    // 'linea'  => isset($datos[1]) ? trim($datos[1]) : 'SIN LINEA',
                    'linea' => trim($datos[1]),
                ]);
            }
            fclose($gestor);
        }
    }
}
