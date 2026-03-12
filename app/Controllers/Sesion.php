<?php

namespace App\Controllers;
use App\Models\AuditoriaModel;
use App\Models\UsuarioModel;
use App\Models\PermisoRolModel;
use App\Models\UsuarioRolModel;
use App\Models\RolModel;


class Sesion extends BaseController
{

    protected $AuditoriaModel;
    protected $UsuarioModel;
    protected $PermisoRolModel;
    protected $UsuarioRolModel;
    protected $RolModel;

    public function __construct()
    {
        $this->AuditoriaModel = new AuditoriaModel();
        $this->UsuarioModel = new UsuarioModel(); 
        $this->PermisoRolModel = new PermisoRolModel();
        $this->UsuarioRolModel = new UsuarioRolModel();
        $this->RolModel = new RolModel();

    }
    public function index(): void
    {
        $data = [
            'titulo'     => "Inicio de sesión",
            'noLayout'  => true
        ];
        echo view('sesion',$data);
    }

    public function inicio_sesion()
    {
        helper(['form']);

        $rules = [
            'correo_electronico' => 'required|valid_email',
            'contrasena'         => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->with('error', 'Debe ingresar un correo válido y una contraseña.');
        }

        $email = $this->request->getPost('correo_electronico');
        $password = $this->request->getPost('contrasena');

        $user = $this->UsuarioModel
            ->where('correo_electronico', $email)
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Correo o contraseña incorrectos.');
        }

        if (!password_verify($password, $user['contrasena'])) {
            return redirect()->back()->with('error', 'Correo o contraseña incorrectos.');
        }

        $userRole = $this->UsuarioRolModel
            ->where('id_usuario', $user['id_usuario'])
            ->first();

        if (!$userRole) {
            return redirect()->back()->with('error', 'El usuario no tiene roles asignados.');
        }

        $roleId = $userRole['id_rol'];

        $rolInfo = $this->RolModel
            ->select('nombre_rol')
            ->where('id_rol', $roleId)
            ->first();
        
        $roleName = $rolInfo['nombre_rol'] ?? 'Rol Desconocido';

        $permissions = $this->PermisoRolModel
            ->obtenerPermisosDetalladosPorRol($roleId);

        $modules = [];
        $permissionsByModule = [];

        foreach ($permissions as $p) {
            $modules[$p['id_modulo']] = $p['nombre_modulo'];
            $permissionsByModule[$p['id_modulo']][] = $p['id_permiso'];
        }

        $sessionData = [
            'usuario' => [
                'id_usuario'    => $user['id_usuario'],
                'nombre'  => $user['nombre'],
                'correo_electronico' => $user['correo_electronico'],
                'sexo' => $user['sexo']
            ],
            'rol' => [ 
                'id_rol'     => $roleId, 
                'nombre_rol' => $roleName,
            ], 
            'modulos'     => $modules,
            'permisos' => $permissionsByModule,
            'logged_in'   => true
        ];

        $permissionsJs = [];

        foreach ($permissions as $p) {

            $moduleName     = strtolower($p['nombre_modulo']);
            $permissionName = strtolower($p['nombre_permiso']);

            if (!isset($permissionsJs[$moduleName])) {
                $permissionsJs[$moduleName] = [];
            }

            $permissionsJs[$moduleName][] = $permissionName;
        }

        $sessionData['permissions_js'] = $permissionsJs;

        session()->set($sessionData);

        $user_id_to_update = $user['id_usuario'];

        $data_to_update = [
            'last_login_at' => date('Y-m-d H:i:s')
        ];

        $this->UsuarioModel->update($user_id_to_update, $data_to_update);

        session()->set($sessionData);
        
        return redirect()->to(base_url('/tablero'));
    }
    public function cerrar_sesion()
    {
        session()->destroy();
        return redirect()->to(base_url());
    }

}
