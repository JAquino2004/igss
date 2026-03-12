<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UsuarioModel;
use App\Models\RolModel;
use App\Models\UsuarioRolModel;
use App\Models\AuditoriaModel;


class Usuarios extends Controller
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
    public function registro()
    {
        $data = [
            'validation' => \Config\Services::validation(),
            'roles'      => $this->rolModel->findAll(),
            'titulo'     => "Administración de usuarios"
        ];

        echo view('usuarios', $data);
    }
    public function obtener_datos_dt()
    {
        $usuario_logeado = session()->get('usuario');

        $id_usuario_logeado = $usuario_logeado['id_usuario'] ?? null; 


        $usuariosConRol = $this->usuarioModel
            ->select('usuarios.id_usuario, usuarios.nombre, usuarios.correo_electronico,usuarios.sexo, usuarios.is_active, rol.nombre_rol, rol.id_rol')
            ->join('usuarios_roles roles', 'roles.id_usuario = usuarios.id_usuario', 'left')
            ->join('roles rol', 'rol.id_rol = roles.id_rol', 'left')
            ->where('usuarios.deleted_at IS NULL')
            ->orderBy('usuarios.id_usuario', 'DESC');

        if ($id_usuario_logeado !== null) {
            $usuariosConRol = $usuariosConRol->where('usuarios.id_usuario !=', $id_usuario_logeado);
        }

        $usuariosConRol = $usuariosConRol
            ->findAll();


        $datosFormateados = [];

        foreach ($usuariosConRol as $usuario) {
            $idRol = $usuario['id_rol'] ?? 0;

            $acciones = '';

            if (can('usuarios', 'editar')) {
                $acciones .= '
                <a href="javascript:void(0);" class="btn btn-sm btn-text-secondary rounded-pill btn-icon item-edit me-1" 
                    data-id="' . $usuario['id_usuario'] . '"
                    data-nombre="' . $usuario['nombre'] . '"
                    data-correo="' . $usuario['correo_electronico'] . '"
                    data-sexo="' . $usuario['sexo'] . '"
                    data-is_active="' . $usuario['is_active'] . '"
                    data-idrol="' . $idRol . '">
                    <i class="mdi mdi-pencil-outline"></i>
                </a>
                ';
            }

            if (can('usuarios', 'eliminar')) {
                $acciones .= '
                <a href="javascript:void(0);" class="btn btn-sm btn-text-secondary rounded-pill btn-icon btn-delete-record" 
                        data-id="' . $usuario['id_usuario'] . '"
                        data-name="' . $usuario['nombre'] . '">
                    <i class="mdi mdi-delete-outline"></i>
                </a>
                ';
            }

            if ($acciones === '') {
                $acciones = '<span class="text-muted">Sin permisos</span>';
            }

            $datosFormateados[] = [
                ''                     => '',
                'id_usuario'           => $usuario['id_usuario'],
                'nombre'               => $usuario['nombre'],
                'correo_electronico'   => $usuario['correo_electronico'],
                'is_active'            => $usuario['is_active'],
                'rol'                  => $usuario['nombre_rol'] ?? 'Sin Rol',
                'id_rol'               => $idRol,
                'acciones'             => $acciones,
            ];
            
        }

        return $this->response->setJSON([
            'data' => $datosFormateados
        ]);
    }
    public function obtener_total_usuarios()
    {
        $totalUsuarios = $this->usuarioModel->countAllResults();

        $response = service('response');
        return $response->setJSON([
            'total_usuarios' => $totalUsuarios
        ]);
    }
    public function obtener_total_usuarios_activos()
    {
        $totalActivos = $this->usuarioModel
            ->where('is_active', 1)
            ->countAllResults();
        $response = service('response');
        return $response->setJSON([
            'total_activos' => $totalActivos
        ]);
    }
    public function obtener_total_usuarios_inactivos()
    {
        $totalInactivos = $this->usuarioModel
            ->where('is_active', 0)
            ->countAllResults();
        $response = service('response');
        return $response->setJSON([
            'total_inactivos' => $totalInactivos
        ]);
    }
    public function obtener_total_usuarios_eliminados()
    {
        $totalEliminados = $this->usuarioModel->onlyDeleted()->countAllResults();

        $response = service('response');
        return $response->setJSON([
            'total_eliminados' => $totalEliminados
        ]);
    }
    public function guardar()
    {
        $response = service('response');
        $rules = $this->usuarioModel->getValidationRules();
        $messages = $this->usuarioModel->getValidationMessages();

        $rules['id_rol'] = 'required';
        $messages['id_rol'] = [
            'required' => 'La asignación de un rol es obligatoria.'
        ];

        if (!$this->validate($rules, $messages)) {
            return $response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors()
            ]);
        }

        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');
        $id_rol_seleccionado = $this->request->getPost('id_rol');

        $dataUsuario = [
            'nombre'             => $this->request->getPost('nombre'),
            'correo_electronico' => $this->request->getPost('correo_electronico'),
            'sexo' => $this->request->getPost('sexo'),
            'contrasena'         => password_hash($this->request->getPost('contrasena'), PASSWORD_DEFAULT),
            'is_active'          => 1,
        ];

        $this->db->transStart();

        if ($this->usuarioModel->insert($dataUsuario)) {
            $id_nuevo_usuario = $this->usuarioModel->getInsertID();
            $data_rol_pivote = [
                'id_usuario' => $id_nuevo_usuario,
                'id_rol'     => $id_rol_seleccionado
            ];

            $builder = $this->db->table('usuarios_roles');
            if (!$builder->insert($data_rol_pivote)) {
                $this->db->transRollback();
                return $response->setJSON([
                    'success' => false,
                    'message' => 'Fallo la asignación del rol. La creación del usuario ha sido revertida. usuarios roles'
                ]);
            }

            $mensajeDetalle = sprintf(
                "Creacion del nuevo usuario: %s (%s). Rol asignado: %s. Estado: 1",
                $dataUsuario['nombre'],
                $dataUsuario['correo_electronico'],
                $id_rol_seleccionado
            );

            $detallesAuditoria = [
                'accion' => 'Creacion de Usuario',
                'id_usuario_creado' => $id_nuevo_usuario,
                'rol_asignado' => $id_rol_seleccionado,
                'mensaje' => $mensajeDetalle
            ];
            $detalleJSON = json_encode($detallesAuditoria);

            try {
                $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');

                $this->auditoriaModel->logAction(
                    $userSesion,
                    'usuarios',
                    $id_nuevo_usuario,
                    'REGISTRO',
                    $detalleJSON
                );
            } catch (\Exception $e) {
                $this->db->transRollback();

                return $response->setJSON([
                    'success' => false,
                    'message' => 'FALLO CRÍTICO DE AUDITORÍA. El usuario no fue creado. Causa: ' . $e->getMessage()
                ]);
            }
        } else {
            $this->db->transRollback();
            $errors = $this->usuarioModel->errors();

            $errorMessage = !empty($errors)
                ? 'Error de validación del modelo: ' . implode(' ', $errors)
                : 'Ocurrió un error desconocido al guardar el usuario. Revise logs del servidor.';

            return $response->setJSON([
                'success' => false,
                'message' => $errorMessage
            ]);
        }



        $this->db->transComplete();
        if ($this->db->transStatus() === FALSE) {
            return $response->setJSON([
                'success' => false,
                'message' => 'Error crítico de base de datos. La creación del usuario ha sido revertida. transaccion'
            ]);
        }

        return $response->setJSON([
            'success' => true,
            'message' => 'Usuario y Rol asignados con éxito.'
        ]);
    }
    public function eliminar($id = null)
    {
        $response = service('response');

        if ($id === null) {
            return $response->setJSON(['success' => false, 'message' => 'Error: ID de usuario no especificado.']);
        }
        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');
        $this->db->transStart();

        $builder = $this->db->table('usuarios_roles');
        if (!$builder->where('id_usuario', $id)->delete()) {
            $this->db->transRollback();
            return $response->setJSON(['success' => false, 'message' => 'Fallo al limpiar las asignaciones de rol del usuario.']);
        }

        $auditData = [
            'deleted_by_user_id' => $userSesion, 
            'is_active' => 0,
        ];

        if (!$this->usuarioModel->update($id, $auditData)) {
            $this->db->transRollback();
            return $response->setJSON(['success' => false, 'message' => 'Error al guardar los campos de auditoría de eliminación.']);
        }

        $eliminado = $this->usuarioModel->delete($id);

        if ($eliminado === false) {
            $this->db->transRollback();
            return $response->setJSON(['success' => false, 'message' => 'Error al eliminar el registro principal del usuario.']);
        }

        try {
            $mensajeDetalle = sprintf(
                "Eliminación del usuario con ID: %d. El registro fue marcado como inactivo (is_active=0) y eliminado (deleted_at).",
                $id
            );

            $detallesAuditoria = [
                'accion' => 'Eliminación Suave de Usuario',
                'id_usuario_eliminado' => $id,
                'usuario_auditor' => $userSesion,
                'mensaje' => $mensajeDetalle
            ];
            $detalleJSON = json_encode($detallesAuditoria);

            $this->auditoriaModel->logAction(
                $userSesion,
                'usuarios',
                $id,
                'ELIMINACION',
                $detalleJSON
            );
        } catch (\Exception $e) {
            $this->db->transRollback();
            return $response->setJSON([
                'success' => false,
                'message' => 'FALLO CRÍTICO DE AUDITORÍA al registrar la eliminación. La eliminación fue revertida. Causa: ' . $e->getMessage()
            ]);
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === FALSE) {
            return $response->setJSON(['success' => false, 'message' => 'Error crítico de base de datos. La eliminación fue revertida.']);
        }

        return $response->setJSON(['success' => true, 'message' => 'Usuario y asignaciones de rol eliminados con éxito.']);
    }
    public function actualizar($id = null)
    {
        $response = service('response');
        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');
        $id = $id ?? $this->request->getPost('id_usuario');

        if ($id === null) {
            return redirect()->to(route_to('usuarios_registro'))->with('error', 'ID de usuario no especificado para actualizar.');
        }

        $rules = $this->usuarioModel->getValidationRules();
        $messages = $this->usuarioModel->getValidationMessages();
        $rules['correo_electronico'] = "required|max_length[100]|valid_email|is_unique[usuarios.correo_electronico,id_usuario,{$id}]";
        if ($this->request->getPost('contrasena') === '') {
            unset($rules['contrasena']);
        }
        $rules['id_rol'] = 'required';
        $messages['id_rol'] = ['required' => 'La asignación de un rol es obligatoria.'];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $dataUsuario = [
            'nombre'             => $this->request->getPost('nombre'),
            'correo_electronico' => $this->request->getPost('correo_electronico'),
            'sexo' => $this->request->getPost('sexo'),
        ];
        $contrasena = $this->request->getPost('contrasena');
        if ($contrasena !== '') {
            $dataUsuario['contrasena'] = $contrasena;
        }
        $id_rol_seleccionado = $this->request->getPost('id_rol');
        $this->db->transStart();

        $this->usuarioModel->skipValidation(true);

        $resultadoUpdate = $this->usuarioModel->update($id, $dataUsuario);

        $this->usuarioModel->skipValidation(false);

        if ($resultadoUpdate === false) {
            $this->db->transRollback();
            $errorModel = $this->usuarioModel->errors();
            if (!empty($errorModel)) {
                return redirect()->back()->withInput()->with('errors', $errorModel);
            }
            return redirect()->back()->with('error', 'Ocurrió un error al actualizar el usuario principal. Verifique la longitud del campo "contrasena" en su DB.');
        }

        $data_rol_pivote = ['id_rol' => $id_rol_seleccionado];
        $builder = $this->db->table('usuarios_roles');


        if (!$builder->where('id_usuario', $id)->update($data_rol_pivote)) {
            $this->db->transRollback();
            return redirect()->back()->with('error', 'Fallo al actualizar la asignación del rol.');
        }

        $mensajeDetalle = sprintf(
            "Actualización del usuario con ID: %d. Nombre: %s. Correo: %s. Nuevo Rol asignado: %s.",
            $id,
            $dataUsuario['nombre'],
            $dataUsuario['correo_electronico'],
            $dataUsuario['sexo'],
            $id_rol_seleccionado
        );

        $detallesAuditoria = [
            'accion' => 'Actualizacion de Usuario',
            'id_usuario_actualizado' => $id,
            'nombre' => $dataUsuario['nombre'],
            'correo' => $dataUsuario['correo_electronico'],
            'sexo' => $dataUsuario['sexo'],
            'rol_asignado' => $id_rol_seleccionado,
            'mensaje' => $mensajeDetalle
        ];

        if ($contrasena !== '') {
            $detallesAuditoria['mensaje'] .= " (Contraseña modificada)";
        }

        $detalleJSON = json_encode($detallesAuditoria);

        try {
            $this->auditoriaModel->logAction(
                $userSesion,
                'usuarios',
                $id,
                'MODIFICACION',
                $detalleJSON
            );
        } catch (\Exception $e) {
            $this->db->transRollback();

            return $response->setJSON([
                'success' => false,
                'message' => 'FALLO CRÍTICO DE AUDITORÍA. La actualización del usuario fue revertida. Causa: ' . $e->getMessage()
            ]);
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === FALSE) {
            return redirect()->back()->with('error', 'Error crítico de base de datos. La actualización ha sido revertida.');
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Usuario y Rol actualizados con éxito.']);
    }
    public function actualizar_estado_usuario($id = null)
    {
        $response = service('response');
        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');

        $response = [
            'success' => false,
            'message' => 'Error interno del servidor.',
        ];

        if ($this->request->getMethod() !== 'POST') {
            $response['message'] = 'Método no permitido (Debe ser POST).';
            return $this->response->setStatusCode(405)->setJSON($response);
        }


        if (!$this->request->isAJAX()) {
            $response['message'] = 'Solicitud debe ser AJAX.';
            return $this->response->setStatusCode(400)->setJSON($response);
        }

        $userId = (int)$id;
        $newStatus = $this->request->getPost('is_active');
        $newStatusInt = (int)$newStatus;
        $statusTexto = $newStatusInt === 1 ? 'ACTIVO' : 'INACTIVO';

        if (empty($userId) || !in_array($newStatus, ['0', '1'])) {
            $response['message'] = 'ID de usuario o estado incompletos/inválidos.';
            return $this->response->setJSON($response);
        }

        $usuarioModel = new UsuarioModel();

        try {

            $usuarioAnterior = $usuarioModel->find($userId);
            if (!$usuarioAnterior) {
                $response['message'] = 'Usuario no encontrado.';
                return $this->response->setJSON($response);
            }

            $estado_anterior_texto = $usuarioAnterior['is_active'] === 1 ? 'ACTIVO' : 'INACTIVO';

            $data = [
                'is_active' => (int)$newStatus,
                'updated_at' => new \CodeIgniter\I18n\Time('now')
            ];

            $usuarioModel->skipValidation(true)->update($userId, $data);

            if ($usuarioModel->db()->affectedRows() > 0) {

                $mensajeDetalle = sprintf(
                    "Cambio de estado del usuario %s (ID: %d). Nuevo Estado: %s.",
                    $usuarioAnterior['nombre'],
                    $userId,
                    $statusTexto
                );

                $detallesAuditoria = [
                    'accion' => 'Cambio de Estado',
                    'id_usuario_afectado' => $userId,
                    'nombre_afectado' => $usuarioAnterior['nombre'],
                    'estado_anterior' => $estado_anterior_texto,
                    'nuevo_estado' => $statusTexto,
                    'mensaje' => $mensajeDetalle
                ];

                $detalleJSON = json_encode($detallesAuditoria);

                try {
                    $this->auditoriaModel->logAction(
                        $userSesion,
                        'usuarios',
                        $userId,
                        'MODIFICACION',
                        $detalleJSON
                    );

                    $response['success'] = true;
                    $response['message'] = 'Estado del usuario actualizado correctamente.';
                } catch (\Exception $e) {
                    log_message('error', 'FALLO CRÍTICO DE AUDITORÍA al cambiar estado (ID: ' . $userId . '): ' . $e->getMessage());
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'El estado del usuario se actualizó, pero hubo un FALLO CRÍTICO DE AUDITORÍA: ' . $e->getMessage()
                    ]);
                }
            } else {
                if ($usuarioModel->find($userId)) {
                    $response['success'] = true;
                    $response['message'] = 'El estado ya era el solicitado. No se realizaron cambios en la base de datos.';
                } else {
                    $response['message'] = 'Usuario no encontrado.';
                }
            }
        } catch (\Exception $e) {
            log_message('error', 'Error al actualizar estado de usuario (ID: ' . $userId . '): ' . $e->getMessage());
            $response['message'] = 'Error en la base de datos: ' . $e->getMessage();
        }

        if ($response['success'] === true && config('Security')->csrfProtection === 'on') {
            $response['csrfName'] = csrf_token();
            $response['csrfHash'] = csrf_hash();
        }
        return $this->response->setJSON($response);
    }
}