<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\AuditoriaModel;
use App\Models\RolModel;
use App\Models\ModuloModel;
use App\Models\PermisoModel;
use App\Models\PermisoRolModel;

class PermisosRoles extends BaseController
{

    protected $AuditoriaModel;
    protected $RolModel;
    protected $ModuloModel;
    protected $PermisoModel;
    protected $PermisoRolModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->RolModel = new RolModel();
        $this->AuditoriaModel = new AuditoriaModel();
        $this->ModuloModel = new ModuloModel();
        $this->PermisoModel = new PermisoModel(); 
        $this->PermisoRolModel = new PermisoRolModel();
    }
    public function registro()
    {
        $roles = $this->RolModel
            ->select('roles.*')
            ->join('usuarios_roles', 'usuarios_roles.id_rol = roles.id_rol')
            ->groupBy('roles.id_rol') 
            ->findAll();
            
        $data = [
            'validation' => \Config\Services::validation(),
            'roles' => $roles,
        ];

        $data['titulo'] = "Administración de permisos por roles";
        echo view('permisosRoles', $data);
    }

    public function obtener_datos_permisos()
    {
        try{
            $modulos = $this->ModuloModel->where('deleted_at', null)->findAll();
            $permisos = $this->PermisoModel->where('deleted_at', null)->findAll();

            if (empty($modulos)) {
                return $this->respond([
                    'status'  => 200,
                    'error'   => false,
                    'data'    => ['modulos' => [], 'permisos' => $permisos],
                    'message' => 'No se encontraron módulos registrados.',
                ], 200);
            }

            return $this->respond([
                'status' => 200,
                'error'  => false,
                'data'   => ['modulos' => $modulos, 'permisos' => $permisos], 
                'message' => 'Estructura de permisos obtenida exitosamente.',
            ], 200);

            
        }catch(\Exception $e){
            log_message('error', 'Error al obtener datos de permisos: ' . $e->getMessage());
            return $this->failServerError('Error interno del servidor al cargar la estructura de permisos.', $e->getCode() ?: 500);
        }
    }

    public function obtener_permisos_rol(int $rolId)
    {
        try {
            $permisos = $this->PermisoRolModel->obtenerPermisosDetalladosPorRol($rolId);

            if (empty($permisos)) {
                return $this->respond([
                    'status'  => 200,
                    'error'   => false,
                    'data'    => [],
                    'message' => 'No se encontraron permisos asignados para este rol.',
                ], 200);
            }

            return $this->respond([
                'status' => 200,
                'error'  => false,
                'data'   => $permisos, 
                'message' => 'Permisos cargados exitosamente.',
            ], 200);

        } catch (\Exception $e) {
            log_message('error', 'Error al obtener permisos por rol: ' . $e->getMessage());
            return $this->failServerError('Error interno del servidor al cargar los permisos.', $e->getCode() ?: 500);
        }
    }

    public function guardar(): \CodeIgniter\HTTP\ResponseInterface 
    {
        $data = json_decode($this->request->getBody(), true);

        $rules = [
            'id_rol'   => 'required|integer',
            'permisos' => 'required'
        ];

        if (!$this->validate($rules, $data)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $rolId = $data['id_rol'];
        $permisosData = $data['permisos'];

        try {
            $this->PermisoRolModel->guardarPermisosPorRol($rolId, $permisosData);

            $userSesion = session()->get('usuario')['id'] ?? (int)env('DEFAULT_USER_ID', 1);

            $mensajeDetalle = sprintf(
                "Actualización de permisos para el Rol ID %s. Permisos asignados: %s",
                $rolId,
                json_encode($permisosData)
            );

            $detallesAuditoria = [
                'accion' => 'Actualización de Permisos de Rol',
                'id_rol' => $rolId,
                'permisos_asignados' => $permisosData,
                'mensaje' => $mensajeDetalle
            ];

            $detalleJSON = json_encode($detallesAuditoria);

    
            $this->AuditoriaModel->logAction(
                $userSesion,
                'permisos_roles', 
                $rolId,           
                'ACTUALIZAR',       
                $detalleJSON       
            );

            $menuHTML = view('Template/aside');

            return $this->respond([
                'status'  => 200,
                'error'   => false,
                'message' => 'Permisos del rol actualizados correctamente.',
                'menu_html' => $menuHTML
            ], 200);

        } catch (\Exception $e) {
            log_message('error', 'Error al guardar permisos en el modelo: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return $this->failServerError('Error interno del servidor al procesar el guardado de permisos.', $e->getCode() ?: 500);
        }
    }
}