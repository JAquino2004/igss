<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermisoRolSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $permisos_acciones = [
            'Ver',
            'Crear',
            'Editar',
            'Eliminar',
            'Exportar'
        ];

        $db->table('permisos_roles')->emptyTable();
        $db->table('permisos')->emptyTable(); 
        
        $permisos_a_insertar = [];
        $current_datetime = date('Y-m-d H:i:s');

        foreach ($permisos_acciones as $accion) {
            $permisos_a_insertar[] = [
                'nombre_permiso' => $accion, 
                'created_at'     => $current_datetime,
                'updated_at'     => $current_datetime,
            ];
        }
        
        $db->table('permisos')->insertBatch($permisos_a_insertar);
        
        $rol = $db->table('roles')
                    ->select('id_rol')
                    ->where('nombre_rol', 'superAdministrador')
                    ->get()
                    ->getRow();

        if (!$rol) { $db->transRollback(); return; }
        $id_rol_admin = $rol->id_rol;


        $modulos = $db->table('modulos')
                        ->select('id_modulo')
                        ->get()
                        ->getResultArray();

        if (empty($modulos)) { $db->transRollback(); return; }

        $permisos_simples = $db->table('permisos')
                                ->select('id_permiso')
                                ->get()
                                ->getResultArray();
        if (empty($permisos_simples)) {  $db->transRollback(); return; }

        $permisos_rol_a_insertar = []; 

        foreach ($modulos as $modulo) {
            $id_modulo = $modulo['id_modulo'];

            foreach ($permisos_simples as $permiso) {
                $id_permiso = $permiso['id_permiso'];

                $permisos_rol_a_insertar[] = [
                    'id_rol'                  => $id_rol_admin,
                    'permisos_id_permiso'     => $id_permiso, 
                    'modulos_id_modulo'       => $id_modulo,  
                ];
            }
        }

        $db->table('permisos_roles')->insertBatch($permisos_rol_a_insertar);
        
        $db->transComplete(); 

        if ($db->transStatus() === FALSE) {
            echo "Error: Falló la transacción de permisos y roles.\n";
        } else {
            $total_asignaciones = count($modulos) * count($permisos_simples);
            echo "✅ " . $total_asignaciones . " asignaciones de permisos modulares creadas para el rol 'superAdministrador' exitosamente.\n";
        }
    }
}