<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DepartamentosSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['departamento' => 'Alta Verapaz'],
            ['departamento' => 'Baja Verapaz'],
            ['departamento' => 'Chimaltenango'],
            ['departamento' => 'Chiquimula'],
            ['departamento' => 'El Progreso'],
            ['departamento' => 'Escuintla'],
            ['departamento' => 'Guatemala'],
            ['departamento' => 'Huehuetenango'],
            ['departamento' => 'Izabal'],
            ['departamento' => 'Jalapa'],
            ['departamento' => 'Jutiapa'],
            ['departamento' => 'Petén'],
            ['departamento' => 'Quetzaltenango'],
            ['departamento' => 'Quiché'],
            ['departamento' => 'Retalhuleu'],
            ['departamento' => 'Sacatepéquez'],
            ['departamento' => 'San Marcos'],
            ['departamento' => 'Santa Rosa'],
            ['departamento' => 'Sololá'],
            ['departamento' => 'Suchitepéquez'],
            ['departamento' => 'Totonicapán'],
            ['departamento' => 'Zacapa'],
        ];

        // Inserción masiva
        $this->db->table('departamento')->insertBatch($data);
    }
}
