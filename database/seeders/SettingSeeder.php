<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Core\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $configuraciones = [
            ['key' => 'nombre_negocio', 'value' => 'Academia de Natación', 'group' => 'general'],
            ['key' => 'tolerancia_minutos_default', 'value' => '5', 'group' => 'academy'],
            ['key' => 'duracion_clase_minutos', 'value' => '60', 'group' => 'academy'],
            ['key' => 'limite_descuento_porcentaje', 'value' => '15', 'group' => 'store'],
            ['key' => 'alerta_stock_bajo', 'value' => 'true', 'group' => 'store'],
            ['key' => 'permitir_venta_negativo', 'value' => 'false', 'group' => 'store'],
            ['key' => 'hueco_jornada_minutos', 'value' => '30', 'group' => 'staff'],
            ['key' => 'politica_default', 'value' => 'profesor_hora', 'group' => 'staff'],
        ];

        foreach ($configuraciones as $config) {
            Setting::firstOrCreate(['key' => $config['key']], $config);
        }
    }
}
