<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ModuloSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        
        $modulos = [
            'Usuarios',
            'Modulos',
            'Permisos',
            'Roles',
            'Permisos por Rol'
        ];

        $data = [];
        $current_datetime = date('Y-m-d H:i:s');

        foreach ($modulos as $modulo_nombre) {
            $data[] = [
                'nombre_modulo' => $modulo_nombre,
                'created_at'    => $current_datetime,
                'updated_at'    => $current_datetime,
            ];
        }

        $db->transStart();

        $db->table('modulos')->insertBatch($data); 
        
        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            echo "Error: Falló la inserción de los módulos.\n";
        } else {
            echo "Módulos de administración insertados exitosamente.\n";
        }
    }
}