<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AuditoriaModel;
use App\Models\PermisoModel;


class Permisos extends BaseController
{

    protected $AuditoriaModel;
    protected $PermisoModel;

    public function __construct()
    {
        $this->AuditoriaModel = new AuditoriaModel();
        $this->PermisoModel = new PermisoModel();
    }
    public function registro()
    {
        $data = [
            'validation' => \Config\Services::validation(),
        ];

        $data['titulo'] = "Administración de permisos";
        echo view('permisos', $data);
    }

    public function obtener_total_permiso()
    {
        $totalPermisos = $this->PermisoModel->countAllResults();

        $response = service('response');
        return $response->setJSON([
            'total_permisos' => $totalPermisos
        ]);
    }
    
    public function obtener_datos_dt()
    {
        $permisos = $this->PermisoModel->findAll();

        $datosFormateados = [];

        foreach ($permisos as $permiso) {
            $idPermiso = $permiso['id_permiso'];
            $nombrePermiso = $permiso['nombre_permiso'];

            $acciones = '';
            if (can('permisos', 'editar')) {
                $acciones .= '
                    <a href="javascript:void(0);" class="btn btn-sm btn-text-secondary rounded-pill btn-icon item-edit me-1" 
                        data-id="' . $idPermiso . '"
                        data-nombre="' . $nombrePermiso . '"
                        >
                    <i class="mdi mdi-pencil-outline"></i>
                    </a>
                ';
            }

            if (can('permisos', 'eliminar')) {
                $acciones .= '
                    <a href="javascript:void(0);" class="btn btn-sm btn-text-secondary rounded-pill btn-icon btn-delete-record" 
                            data-id="' . $idPermiso . '"
                            data-name="' . $nombrePermiso . '"
                            >
                        <i class="mdi mdi-delete-outline"></i>
                    </a>
                ';
            }

            if ($acciones === '') {
                $acciones = '<span class="text-muted">Sin permisos</span>';
            }

            $datosFormateados[] = [
                ''                     => '', 
                'id_permiso'           => $idPermiso,
                'nombre_permiso'       => $nombrePermiso,
                'acciones'             => $acciones,
            ];
        }

        return $this->response->setJSON([
            'data' => $datosFormateados
        ]);
    }
    public function guardar()
    {
        $response = service('response');
        $rules = $this->PermisoModel->getValidationRules();
        $messages = $this->PermisoModel->getValidationMessages();

        if (!$this->validate($rules, $messages)) {
            return $response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors()
            ]);
        }

        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');


        $dataPermisos = [
            'nombre_permiso' => $this->request->getPost('nombre_permiso')
        ];

        if ($this->PermisoModel->insert($dataPermisos)) {
            $id_permiso_creado = $this->PermisoModel->getInsertID();
        
            $mensajeDetalle = sprintf(
                "Creacion del nuevo permiso: %s (ID: %d)",
                $dataPermisos['nombre_permiso'],
                $id_permiso_creado
            );

            $detallesAuditoria = [
                'id_permiso_creado' => $id_permiso_creado,
                'nombre_permiso_creado' => $dataPermisos['nombre_permiso'],
                'mensaje_resumen' => $mensajeDetalle 
            ];

            $detalleJSON = json_encode($detallesAuditoria);

            try {
                $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');

                $this->AuditoriaModel->logAction(
                    $userSesion,
                    'permisos',
                    $id_permiso_creado,
                    'REGISTRO',
                    $detalleJSON
                );
            } catch (\Exception $e) {
                return $response->setJSON([
                    'success' => false,
                    'message' => 'FALLO CRÍTICO DE AUDITORÍA. El permiso no fue creado. Causa: ' . $e->getMessage()
                ]);
            }
        } else {
            $errors = $this->PermisoModel->errors();

            $errorMessage = !empty($errors)
                ? 'Error de validación del modelo: ' . implode(' ', $errors)
                : 'Ocurrió un error desconocido al guardar el usuario. Revise logs del servidor.';

            return $response->setJSON([
                'success' => false,
                'message' => $errorMessage
            ]);
        }

        return $response->setJSON([
            'success' => true,
            'message' => 'Permiso creado con éxito.'
        ]);
    }

    public function actualizar($id = null)
    {
        $response = service('response');
        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');
        $id = $id ?? $this->request->getPost('id_permiso'); 

        if ($id === null || !is_numeric($id)) {
            return $response->setJSON([
                'success' => false,
                'message' => 'ID de permiso no especificado o inválido para actualizar.'
            ])->setStatusCode(400);
        }
        
        $rules = $this->PermisoModel->getValidationRules() ?? [];
        $messages = $this->PermisoModel->getValidationMessages() ?? [];
        $rules['nombre_permiso'] = "required|max_length[100]|is_unique[permisos.nombre_permiso,id_permiso,{$id}]";

        if (!$this->validate($rules, $messages)) {
            return $response->setJSON([
                'success' => false,
                'message' => 'Error de validación en los datos del permiso.',
                'errors'  => $this->validator->getErrors()
            ])->setStatusCode(400);
        }

        $dataPermiso = [
            'nombre_permiso' => $this->request->getPost('nombre_permiso'),
        ];

        $this->PermisoModel->skipValidation(true);
        $resultadoUpdate = $this->PermisoModel->update($id, $dataPermiso);


        if ($resultadoUpdate === false) {
            $errorModel = $this->PermisoModel->errors();
            if (!empty($errorModel)) {
                return $response->setJSON([
                    'success' => false,
                    'message' => 'Error al actualizar el permiso en la base de datos.',
                    'errors' => $errorModel
                ])->setStatusCode(500);
            }
            return $response->setJSON([
                'success' => false,
                'message' => 'Ocurrió un error desconocido al actualizar el permiso.'
            ])->setStatusCode(500);
        }

        $mensajeDetalle = sprintf(
            "Actualización del permiso con ID: %d. Nuevo Nombre: %s.",
            $id,
            $dataPermiso['nombre_permiso']
        );

        $detallesAuditoria = [
            'accion' => 'Actualizacion de permisos',
            'id_permiso_actualizado' => $id,
            'nombre_permiso' => $dataPermiso['nombre_permiso'],
            'mensaje' => $mensajeDetalle
        ];

        $detalleJSON = json_encode($detallesAuditoria);

        try {
            $this->AuditoriaModel->logAction(
                $userSesion,
                'permisos',
                $id,
                'MODIFICACION',
                $detalleJSON
            );
        } catch (\Exception $e) {
            log_message('error', 'Fallo CRÍTICO de AUDITORÍA al actualizar permiso ' . $id . ': ' . $e->getMessage());
            return $response->setJSON([
                'success' => true,
                'message' => 'Permiso actualizado con éxito. (ADVERTENCIA: Fallo al registrar la auditoría.)'
            ]);
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Permiso actualizado con éxito.']); 
    }

    public function eliminar($id = null)
    {
        $response = service('response');

        if ($id === null) {
            return $response->setJSON(['success' => false, 'message' => 'Error: ID del permiso no especificado.']);
        }
        
        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');
        $auditData = [
            'deleted_by_user_id' => $userSesion, 
        ];

        if (!$this->PermisoModel->update($id, $auditData)) {
            return $response->setJSON(['success' => false, 'message' => 'Error al marcar el usuario de eliminación del permiso.']);
        }

        $eliminado = $this->PermisoModel->delete($id, false); 

        if ($eliminado === false) {
            return $response->setJSON(['success' => false, 'message' => 'Error al eliminar el registro del permiso (soft delete fallido).']);
        }
        
        try {
            $mensajeDetalle = sprintf(
                "Eliminación suave del permiso con ID: %d",
                $id
            );

            $detallesAuditoria = [
                'accion' => 'Eliminación Suave del permiso',
                'id_permiso_afectado' => $id,
                'usuario_auditor' => $userSesion,
                'mensaje' => $mensajeDetalle
            ];
            $detalleJSON = json_encode($detallesAuditoria);

            $this->AuditoriaModel->logAction(
                $userSesion,
                'permisos',
                $id,
                'ELIMINACION',
                $detalleJSON
            );
            
        } catch (\Exception $e) {
            log_message('error', 'Fallo CRÍTICO de auditoría para la eliminación del permiso ID ' . $id . ': ' . $e->getMessage());
            return $response->setJSON(['success' => true, 'message' => 'Permiso eliminado con éxito. Advertencia: Fallo al registrar la traza de auditoría.']);
        }

        return $response->setJSON(['success' => true, 'message' => 'Permiso eliminado con éxito.']);
    }
}