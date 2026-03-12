<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ModuloModel;
use App\Models\AuditoriaModel;


class Modulos extends BaseController
{
    protected $moduloModel;
    protected $AuditoriaModel;
    public function __construct()
    {
        $this->moduloModel = new ModuloModel();
        $this->AuditoriaModel = new AuditoriaModel();
    }

    public function registro()
    {
        $data = [
            'validation' => \Config\Services::validation(),
            'roles'      => $this->moduloModel->findAll(),
            'titulo'     => "Administración de módulos"
        ];

        echo view('modulos', $data);
    }

    public function obtener_datos_dt()
    {
        $modulos = $this->moduloModel->findAll();

        $datosFormateados = [];

        foreach ($modulos as $modulo) {
            $acciones = '';
            if (can('modulos', 'editar')) {
                $acciones .= '
                    <a href="javascript:void(0);" class="btn btn-sm btn-text-secondary rounded-pill btn-icon item-edit me-1" 
                        data-id="' . $modulo->id_modulo . '"
                        data-nombre="' . $modulo->nombre_modulo . '"
                    >
                    <i class="mdi mdi-pencil-outline"></i>
                    </a>
                ';
            }

            if (can('modulos', 'eliminar')) {
                $acciones .= '
                    <a href="javascript:void(0);" class="btn btn-sm btn-text-secondary rounded-pill btn-icon btn-delete-record" 
                            data-id="' . $modulo->id_modulo . '"
                            data-name="' . $modulo->nombre_modulo . '"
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
                'id_modulo'            => $modulo->id_modulo,
                'nombre_modulo'        => $modulo->nombre_modulo,
                'acciones'             => $acciones,
            ];
        }

        return $this->response->setJSON([
            'data' => $datosFormateados
        ]);
    }

    public function obtener_total_modulos()
    {
        $totalModulos = $this->moduloModel->countAllResults();

        $response = service('response');
        return $response->setJSON([
            'total_modulos' => $totalModulos
        ]);
    }

    public function obtener_total_modulos_eliminados()
    {
        $totalEliminados = $this->moduloModel->onlyDeleted()->countAllResults();

        $response = service('response');
        return $response->setJSON([
            'total_eliminados' => $totalEliminados
        ]);
    }

    public function guardar()
    {
        $response = service('response');
        $rules = $this->moduloModel->getValidationRules();
        $messages = $this->moduloModel->getValidationMessages();

        if (!$this->validate($rules, $messages)) {
            return $response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors()
            ]);
        }

        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');


        $dataModulos = [
            'nombre_modulo' => $this->request->getPost('nombre_modulo')
        ];

        if ($this->moduloModel->insert($dataModulos)) {
            $id_modulo_creado = $this->moduloModel->getInsertID();
        
            $mensajeDetalle = sprintf(
                "Creacion del nuevo modulo: %s (ID: %d)",
                $dataModulos['nombre_modulo'],
                $id_modulo_creado
            );

            $detallesAuditoria = [
                'id_modulo_creado' => $id_modulo_creado,
                'nombre_modulo_creado' => $dataModulos['nombre_modulo'],
                'mensaje_resumen' => $mensajeDetalle 
            ];

            $detalleJSON = json_encode($detallesAuditoria);

            try {
                $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');

                $this->AuditoriaModel->logAction(
                    $userSesion,
                    'modulos',
                    $id_modulo_creado,
                    'REGISTRO',
                    $detalleJSON
                );
            } catch (\Exception $e) {
                return $response->setJSON([
                    'success' => false,
                    'message' => 'FALLO CRÍTICO DE AUDITORÍA. El modulo no fue creado. Causa: ' . $e->getMessage()
                ]);
            }
        } else {
            $errors = $this->moduloModel->errors();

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
            'message' => 'Módulo creado con éxito.'
        ]);
    }

    public function actualizar($id = null)
    {
        $response = service('response');
        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');
        $id = $id ?? $this->request->getPost('id_modulo'); 

        if ($id === null || !is_numeric($id)) {
            return $response->setJSON([
                'success' => false,
                'message' => 'ID de módulo no especificado o inválido para actualizar.'
            ])->setStatusCode(400);
        }
        
        $rules = $this->moduloModel->getValidationRules() ?? [];
        $messages = $this->moduloModel->getValidationMessages() ?? [];
        $rules['nombre_modulo'] = "required|max_length[100]|is_unique[modulos.nombre_modulo,id_modulo,{$id}]";

        if (!$this->validate($rules, $messages)) {
            return $response->setJSON([
                'success' => false,
                'message' => 'Error de validación en los datos del módulo.',
                'errors'  => $this->validator->getErrors()
            ])->setStatusCode(400);
        }

        $dataModulo = [
            'nombre_modulo' => $this->request->getPost('nombre_modulo'),
        ];

        $this->moduloModel->skipValidation(true);
        $resultadoUpdate = $this->moduloModel->update($id, $dataModulo);


        if ($resultadoUpdate === false) {
            $errorModel = $this->moduloModel->errors();
            if (!empty($errorModel)) {
                return $response->setJSON([
                    'success' => false,
                    'message' => 'Error al actualizar el módulo en la base de datos.',
                    'errors' => $errorModel
                ])->setStatusCode(500);
            }
            return $response->setJSON([
                'success' => false,
                'message' => 'Ocurrió un error desconocido al actualizar el módulo.'
            ])->setStatusCode(500);
        }

        $mensajeDetalle = sprintf(
            "Actualización del Módulo con ID: %d. Nuevo Nombre: %s.",
            $id,
            $dataModulo['nombre_modulo']
        );

        $detallesAuditoria = [
            'accion' => 'Actualizacion de Modulo',
            'id_modulo_actualizado' => $id,
            'nombre_modulo' => $dataModulo['nombre_modulo'],
            'mensaje' => $mensajeDetalle
        ];

        $detalleJSON = json_encode($detallesAuditoria);

        try {
            $this->AuditoriaModel->logAction(
                $userSesion,
                'modulos',
                $id,
                'MODIFICACION',
                $detalleJSON
            );
        } catch (\Exception $e) {
            log_message('error', 'Fallo CRÍTICO de AUDITORÍA al actualizar Módulo ' . $id . ': ' . $e->getMessage());
            return $response->setJSON([
                'success' => true,
                'message' => 'Módulo actualizado con éxito. (ADVERTENCIA: Fallo al registrar la auditoría.)'
            ]);
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Módulo actualizado con éxito.']);
        
    }

    public function eliminar($id = null)
    {
        $response = service('response');

        if ($id === null) {
            return $response->setJSON(['success' => false, 'message' => 'Error: ID del módulo no especificado.']);
        }
        
        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');
        $auditData = [
            'deleted_by_user_id' => $userSesion, 
        ];

        if (!$this->moduloModel->update($id, $auditData)) {
            return $response->setJSON(['success' => false, 'message' => 'Error al marcar el usuario de eliminación del módulo.']);
        }

        $eliminado = $this->moduloModel->delete($id, false); 

        if ($eliminado === false) {
            return $response->setJSON(['success' => false, 'message' => 'Error al eliminar el registro del módulo (soft delete fallido).']);
        }
        
        try {
            $mensajeDetalle = sprintf(
                "Eliminación suave del módulo con ID: %d",
                $id
            );

            $detallesAuditoria = [
                'accion' => 'Eliminación Suave del Módulo',
                'id_modulo_afectado' => $id,
                'usuario_auditor' => $userSesion,
                'mensaje' => $mensajeDetalle
            ];
            $detalleJSON = json_encode($detallesAuditoria);

            $this->AuditoriaModel->logAction(
                $userSesion,
                'modulos',
                $id,
                'ELIMINACION',
                $detalleJSON
            );
            
        } catch (\Exception $e) {
            log_message('error', 'Fallo CRÍTICO de auditoría para la eliminación del módulo ID ' . $id . ': ' . $e->getMessage());
            return $response->setJSON(['success' => true, 'message' => 'Módulo eliminado con éxito. Advertencia: Fallo al registrar la traza de auditoría.']);
        }

        return $response->setJSON(['success' => true, 'message' => 'Módulo eliminado con éxito.']);
    }
}
