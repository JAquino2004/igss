<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\RolModel;
use App\Models\AuditoriaModel;
use App\Models\UsuarioModel;


class Roles extends BaseController
{
    protected $rolModel;
    protected $auditoriaModel;
    protected $db;
    

    public function __construct()
    {
        $this->rolModel = new RolModel();
        $this->auditoriaModel = new AuditoriaModel();
        $this->db = \Config\Database::connect();
    }
    public function registro()
    {
        $data = [
            'validation' => \Config\Services::validation(),
        ];

        $data['titulo'] = "Administración de roles";
        echo view('roles', $data);
    }
    public function obtener_datos_dt()
    {
        $roles = $this->rolModel
            ->select('id_rol, nombre_rol')
            ->orderBy('id_rol', 'DESC')
            ->findAll();

        $datosFormateados = [];

        foreach ($roles as $rol) {
            $acciones = '';

            if (can('roles', 'editar')) {
                $acciones .= '
                <a href="javascript:void(0);" class="btn btn-sm btn-text-secondary rounded-pill btn-icon item-edit me-1" 
                        data-id="' . $rol['id_rol'] . '"
                        data-nombre="' . $rol['nombre_rol'] . '">
                    <i class="mdi mdi-pencil-outline"></i>
                </a>';
            }

            if (can('roles', 'eliminar')) {
                $acciones .= '
                <a href="javascript:void(0);" class="btn btn-sm btn-text-secondary rounded-pill btn-icon btn-delete-record" 
                        data-id="' . $rol['id_rol'] . '"
                        data-name="' . $rol['nombre_rol'] . '">
                    <i class="mdi mdi-delete-outline"></i>
                </a>';
            }

            if ($acciones === '') {
                $acciones = '<span class="text-muted">Sin permisos</span>';
            }

            $datosFormateados[] = [
                ''           => '',
                'id_rol'     => $rol['id_rol'],
                'nombre_rol' => $rol['nombre_rol'], 
                'acciones'   => $acciones,
            ];
        }

        return $this->response->setJSON([
            'data' => $datosFormateados
        ]);
    }
    public function obtener_total_roles()
    {
        $totalRoles = $this->rolModel->countAllResults();

        return $this->response->setJSON([
            'total_roles' => $totalRoles
        ]);
    }
    public function guardar()
    {
        $response = service('response');
        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');

        $dataRol = [ 
            'id_rol'             => $this->request->getPost('id_rol'),           
            'nombre_rol'         => $this->request->getPost('nombre_rol'),
        ];
        
        if (!$this->rolModel->validate($dataRol)) {
            return $response->setJSON([
                'success' => false,
                'errors'  => $this->rolModel->errors() 
            ])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST); 
        }

        $this->rolModel->db->transBegin();

        try {

            if (!$this->rolModel->save($dataRol)) {
                throw new \Exception('Error de base de datos desconocido al guardar el rol.');
            }
            
            $id_rol_afectado = $this->rolModel->getInsertID();
            $nombre_rol_afectado = $dataRol['nombre_rol'];

            $mensajeDetalle = sprintf(
                "%s del Rol: %s (ID: %s).",
                'REGISTRO',
                $nombre_rol_afectado,
                $id_rol_afectado
            );

            $detallesAuditoria = [
                'accion' =>  'REGISTRO',
                'id_rol_afectado' => $id_rol_afectado,
                'nombre_rol' => $nombre_rol_afectado,
                'tipo_operacion' => 'REGISTRO',
                'mensaje' => $mensajeDetalle
            ];
            $detalleJSON = json_encode($detallesAuditoria);

            $this->auditoriaModel->logAction(
                $userSesion,
                'roles',
                $id_rol_afectado,
                'REGISTRO',
                $detalleJSON
            );
            

            $this->rolModel->db->transCommit();
            
            $mensaje = 'Rol registrado con éxito.';

            return $response->setJSON([
                'success' => true,
                'message' => $mensaje
            ])->setStatusCode(ResponseInterface::HTTP_OK);
        } catch (\Exception $e) {
            $this->rolModel->db->transRollback();
            log_message('error', 'Error CRÍTICO al guardar el rol. Causa: ' . $e->getMessage());

            return $response->setJSON([
                'success' => false,
                'message' => 'FALLO CRÍTICO. El rol no fue guardado debido a un error: ' . $e->getMessage()
            ])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
            
    }
    public function actualizar($id = null)
    {

        $id = $id ?? $this->request->getPost('id_rol_hidden'); 

        if ($id === null) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false, 
                'message' => 'ID de rol no especificado para actualizar.'
            ]);
        }

        $rules = [
            'nombre_rol' => "required|min_length[3]|max_length[50]", 
        ];
        $messages = [
            'nombre_rol' => [
                'required'   => 'El nombre del rol es obligatorio.',
                'min_length' => 'El nombre debe tener al menos 3 caracteres.',
                'max_length' => 'El nombre no debe exceder los 50 caracteres.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {

            return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)->setJSON([
                'success' => false,
                'errors' => $this->validator->getErrors(),
                'message' => 'Error de validación. Verifica los campos.'
            ]);
        }

        $dataRol = [
            'nombre_rol' => $this->request->getPost('nombre_rol'), 
        ];

        $resultadoUpdate = $this->rolModel->skipValidation(true)->update($id, $dataRol); 

        if ($resultadoUpdate === false) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)->setJSON([
                'success' => false,
                'message' => 'Error interno del servidor. No se pudo actualizar el rol.',
                'errors' => $this->rolModel->errors()
            ]);
        }

        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');
        $nombre_rol_afectado = $dataRol['nombre_rol'];
        $id_rol_afectado = $id;
        $accion_auditoria = 'ACTUALIZACION';

        $mensajeDetalle = sprintf(
            "%s del Rol: %s (ID: %s).",
            $accion_auditoria,
            $nombre_rol_afectado,
            $id_rol_afectado
        );

        $detallesAuditoria = [
            'accion' => $accion_auditoria,
            'id_rol_afectado' => $id_rol_afectado,
            'nombre_rol_nuevo' => $nombre_rol_afectado,
            'tipo_operacion' => $accion_auditoria,
            'mensaje' => $mensajeDetalle
        ];
        $detalleJSON = json_encode($detallesAuditoria);

        $this->auditoriaModel->logAction(
            $userSesion,
            'roles',
            $id_rol_afectado,
            $accion_auditoria,
            $detalleJSON
        );

        return $this->response->setJSON(['success' => true, 'message' => 'Rol actualizado con éxito.']);
    }

    public function eliminar($id = null)
    {
        $response = service('response');

        if ($id === null) {
            return $response->setJSON(['success' => false, 'message' => 'Error: ID de rol no especificado para eliminar.']);
        }

        if ($this->rolModel->rolAsignado($id)) {
            return $response->setJSON([
                'success' => false,
                'message' => 'El Rol no puede ser eliminado porque está actualmente asignado a uno o más usuarios. Desasígnalo primero.'
            ]);
        }
        
        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');
        $this->db->transStart();

        $eliminado = $this->rolModel->softDeleteWithUser($id, $userSesion);
        
        if ($eliminado === false) {
            $this->db->transRollback();
            $errors = $this->rolModel->errors() ? implode(', ', $this->rolModel->errors()) : 'Error desconocido al ejecutar la eliminación del rol.';
            return $response->setJSON([
                'success' => false, 
                'message' => 'Error al ejecutar la eliminación suave del rol.',
                'errors' => $errors
            ]);
        }

        try {
            $mensajeDetalle = sprintf(
                "Eliminación del Rol con ID: %d. Registro marcado como inactivo.",
                $id
            );

            $detallesAuditoria = [
                'accion' => 'Eliminación  de Rol',
                'id_rol_eliminado' => $id,
                'usuario_auditor' => $userSesion,
                'mensaje' => $mensajeDetalle
            ];
            $detalleJSON = json_encode($detallesAuditoria);

            $this->auditoriaModel->logAction(
                $userSesion,
                'roles',
                $id,
                'ELIMINACION',
                $detalleJSON
            );
        } catch (\Exception $e) {
            $this->db->transRollback();
            return $response->setJSON([
                'success' => false,
                'message' => 'FALLO CRÍTICO DE AUDITORÍA al registrar la eliminación. La eliminación fue revertida.'
            ]);
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === FALSE) {
            return $response->setJSON(['success' => false, 'message' => 'Error crítico de base de datos. La eliminación fue revertida.']);
        }

        return $response->setJSON(['success' => true, 'message' => 'Rol eliminado con éxito.']);
    }

}
