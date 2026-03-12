<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UsuarioModel;
use App\Models\RolModel;
use App\Models\UsuarioRolModel;
use App\Models\AuditoriaModel;


class PerfilUsuario extends Controller
{
    protected $usuarioModel;
    protected $rolModel;
    protected $usuarioRolModel;
    protected $auditoriaModel;
    protected $db;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->rolModel = new RolModel();
        $this->usuarioRolModel = new UsuarioRolModel();
        $this->auditoriaModel = new AuditoriaModel();
        $this->db = \Config\Database::connect();
    }
    public function perfil_usuario()
    {
        $data = [
            'validation' => \Config\Services::validation(),
            'titulo'     => "Administración de usuarios",
            'roles'      => $this->rolModel->findAll()
        ];

        echo view('perfilUsuario', $data);
    }

    public function obtenerDatosUsuarioAjax()
    {
        $session = session();
        $usuarioId = $session->get('usuario')['id_usuario'] ?? null;

        if (!$usuarioId) {
            return $this->response->setJSON(['error' => 'Usuario no autenticado o ID no encontrado'])->setStatusCode(401);
        }

        $datosUsuario = $this->usuarioModel
            ->select('usuarios.id_usuario, usuarios.nombre AS nombre_usuario, usuarios.correo_electronico as correo, usuarios.sexo as sexo, r.nombre_rol, r.id_rol') 
            ->join('usuarios_roles ur', 'ur.id_usuario = usuarios.id_usuario', 'left')
            ->join('roles r', 'r.id_rol = ur.id_rol', 'left')
            ->find($usuarioId);

        if (!$datosUsuario) {
            return $this->response->setJSON(['error' => 'Datos de usuario no encontrados'])->setStatusCode(404);
        }

        // Devolver los datos en formato JSON
        return $this->response->setJSON($datosUsuario);
    }

}