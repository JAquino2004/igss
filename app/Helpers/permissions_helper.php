<?php

use Config\Database;

if (!function_exists('can')) {

    function can(string $module, string $permission): bool
    {
        $db = Config\Database::connect();

        $permRow = $db->table('permisos')
            ->select('id_permiso')
            ->where('nombre_permiso', $permission)
            ->where('deleted_at', null)
            ->get()
            ->getRow();

        if (!$permRow) {
            return false; 
        }

        $permissionId = $permRow->id_permiso;

        $moduleRow = $db->table('modulos')
            ->select('id_modulo')
            ->where('nombre_modulo', $module)
            ->where('deleted_at', null)
            ->get()
            ->getRow();

        if (!$moduleRow) {
            return false; 
        }

        $moduleId = $moduleRow->id_modulo;

        $session = session();
        $roleId = $session->get('rol')['id_rol'] ?? null;

        if (!$roleId) {
            return false; 
        }

        $hasPermission = $db->table('permisos_roles')
            ->where([
                'id_rol'        => $roleId,
                'modulos_id_modulo'     => $moduleId,
                'permisos_id_permiso'    => $permissionId
            ])
            ->countAllResults();

        return $hasPermission > 0;
    }
}
