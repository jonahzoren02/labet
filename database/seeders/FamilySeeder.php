<?php

namespace Database\Seeders;

use App\Models\Family;
use Illuminate\Database\Seeder;

class FamilySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Familia default
        Family::create([
            'detalle' => 'NO ASIGNADO',
        ]);

        $archivo = database_path('data/families.csv');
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

                Family::firstOrCreate([
                    'detalle' => trim($datos[0]),
                ]);
            }
            fclose($gestor);
        }
    }
}
