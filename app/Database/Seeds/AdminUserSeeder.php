<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $db->transStart(); 

        $roleData = [
            'nombre_rol' => 'superAdministrador',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $db->table('roles')->insert($roleData);
        $roleId = $db->insertID(); 

        $password = '123456';
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT); 

        $userData = [
            'nombre'             => 'Admin General',
            'correo_electronico' => 'admin@gmail.com',
            'contrasena'         => $hashedPassword, 
            'created_at'         => date('Y-m-d H:i:s'),
            'updated_at'         => date('Y-m-d H:i:s'),
            'is_active'          => 1,
            'last_login_at'      => null,
        ];

        $db->table('usuarios')->insert($userData);
        $userId = $db->insertID(); 

        $db->table('usuarios')->update(
            ['created_by_user_id' => $userId, 'updated_by_user_id' => $userId],
            ['id_usuario' => $userId]
        );
        $db->table('roles')->update(
            ['created_by_user_id' => $userId, 'updated_by_user_id' => $userId],
            ['id_rol' => $roleId]
        );

        $userRoleData = [
            'id_usuario' => $userId,
            'id_rol'     => $roleId,
        ];

        $db->table('usuarios_roles')->insert($userRoleData);
        
        $db->transComplete(); 
        
        if ($db->transStatus() === FALSE) {
            echo "Error: Falló la transacción del UserRoleSeeder.\n";
        } else {
            echo "Rol 'superAdministrador' y usuario 'admin@yahoo.com' creados exitosamente.\n";
        }
    }
}