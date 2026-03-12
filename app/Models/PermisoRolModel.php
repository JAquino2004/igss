<?php

namespace App\Models;

use CodeIgniter\Model;

class PermisoRolModel extends Model
{
    protected $table = 'permisos_roles'; 
    protected $primaryKey = null;
    protected $useAutoIncrement = false;
    protected $allowedFields = [
        'id_rol',
        'permisos_id_permiso',
        'modulos_id_modulo'
    ];


    public function obtenerPermisosDetalladosPorRol(int $rolId): array
    {
        return $this->db->table('permisos_roles AS pr')
        ->select('
            pr.permisos_id_permiso AS id_permiso,
            pr.modulos_id_modulo AS id_modulo,
            p.nombre_permiso,
            m.nombre_modulo
        ')
        ->join('permisos AS p', 'p.id_permiso = pr.permisos_id_permiso')
        ->join('modulos AS m', 'm.id_modulo = pr.modulos_id_modulo')
        ->where('pr.id_rol', $rolId)
        ->get()
        ->getResultArray();
    }

    public function guardarPermisosPorRol(int $rolId, array $dataToInsert): bool
    {
        $db = \Config\Database::connect();
        $builder = $db->table('permisos_roles'); 

        $db->transStart();
        try {

            $builder->where('id_rol', $rolId)->delete();

            foreach ($dataToInsert as $permiso) {

                $builder->insert([
                    'id_rol'              => $rolId,
                    'permisos_id_permiso' => $permiso['id_permiso'],
                    'modulos_id_modulo'   => $permiso['id_modulo'],
                ]);
            }

            $db->transComplete();
            return $db->transStatus();

        } catch (\Exception $e) {
            log_message('error', 'Fallo de transacción en PermisoModel (guardarPermisosPorRol): ' . $e->getMessage());
            $this->db->transRollback();
            return false;
        }
    }
}