<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BodegaModel;
use App\Models\AuditoriaModel;

class Bodega extends BaseController
{
    protected $bodegaModel;
    protected $AuditoriaModel;
    protected $db;

    public function __construct()
    {
        $this->bodegaModel = new BodegaModel();
        $this->AuditoriaModel = new AuditoriaModel();
        $this->db = \Config\Database::connect();
    }

    public function registro()
    {
        $data = [
            'validation' => \Config\Services::validation(),
            'titulo'     => "Administración de Bodegas",
            'fecha_servidor' => date('d/m/Y')
        ];

        return view('bodega', $data);
    }

    public function obtener_datos_dt()
    {
        $bodegas = $this->bodegaModel->findAll();
        $datosFormateados = [];

        foreach ($bodegas as $bodega) {
            $acciones = '';
            
            // Verificación de permisos para el módulo de bodegas
            if (can('bodega', 'editar')) {
                $acciones .= '
                    <a href="javascript:void(0);" class="btn btn-sm btn-text-secondary rounded-pill btn-icon item-edit me-1" 
                        data-id="' . $bodega->id_bodega . '"
                        data-nombre="' . $bodega->bodega . '"
                        data-direccion="' . $bodega->direccion . '"
                        data-telefono="' . $bodega->noTelefono . '"
                        data-esWhatsApp="' . $bodega->esWhatsApp . '">
                        <i class="mdi mdi-pencil-outline"></i>
                    </a>';
            }

            if (can('bodega', 'eliminar')) {
                $acciones .= '
                    <a href="javascript:void(0);" class="btn btn-sm btn-text-secondary rounded-pill btn-icon btn-delete-record" 
                            data-id="' . $bodega->id_bodega . '"
                            data-name="' . $bodega->bodega . '">
                        <i class="mdi mdi-delete-outline"></i>
                    </a>';
            }

            $datosFormateados[] = [
                ''           => '',
                'id_bodega'  => $bodega->id_bodega,
                'bodega'     => $bodega->bodega,
                'direccion'  => $bodega->direccion,
                'noTelefono' => $bodega->noTelefono,
                'esWhatsApp'  => $bodega->esWhatsApp,
                'acciones'   => $acciones === '' ? '<span>Sin permisos</span>' : $acciones,
            ];
        }

        return $this->response->setJSON(['data' => $datosFormateados]);
    }

    public function obtener_total_bodegas()
    {
        $total = $this->bodegaModel->countAllResults();
        return $this->response->setJSON(['total_bodegas' => $total]);
    }

    public function obtener_total_bodegas_eliminadas()
    {
        $totalEliminados = $this->bodegaModel->onlyDeleted()->countAllResults();
        return $this->response->setJSON(['total_eliminados' => $totalEliminados]);
    }


    public function guardar()
    {
        $response   = service('response');
        $userSesion = session()->get('id_usuario') ?? (int) env('DEFAULT_USER_ID');

        $nombre = trim($this->request->getPost('bodega'));

        /*
        |--------------------------------------------------------------------------
        | Buscar si existe (incluye eliminados)
        |--------------------------------------------------------------------------
        */
        $bodegaExistente = $this->bodegaModel
            ->withDeleted()
            ->asArray()
            ->where('bodega', $nombre)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | EXISTE Y ESTÁ ELIMINADO → PREGUNTAR
        |--------------------------------------------------------------------------
        */
        if ($bodegaExistente && $bodegaExistente['deleted_at'] !== null) {
            return $response->setJSON([
                'success' => false,
                'restore'   => true,
                'id_bodega' => $bodegaExistente['id_bodega'],
                'message'   => 'Esta bodega fue eliminada anteriormente. ¿Desea restaurarla y actualizar sus datos?'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDACIONES NORMALES
        |--------------------------------------------------------------------------
        */
        $rules    = $this->bodegaModel->getValidationRules();
        $messages = $this->bodegaModel->getValidationMessages();

        if (!$this->validate($rules, $messages)) {
            return $response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors()
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | EXISTE Y ESTÁ ACTIVO → ERROR
        |--------------------------------------------------------------------------
        */
        if ($bodegaExistente && $bodegaExistente['deleted_at'] === null) {
            return $response->setJSON([
                'success' => false,
                'errors'  => [
                    'bodega' => 'Ya existe una Bodega activa con este nombre.'
                ]
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | CREAR
        |--------------------------------------------------------------------------
        */

        $data = [
            'bodega'     =>trim($this->request->getPost('bodega')),
            'direccion'     =>trim($this->request->getPost('direccion')),
            'noTelefono' => trim($this->request->getPost('noTelefono')),
            'id_estado'        => 1,
            'esWhatsApp'         => (int) ($this->request->getPost('esWhatsApp') ?: 0)
        ];

        $this->db->transStart();

        if (!$this->bodegaModel->insert($data)) {
            $errorDetallado = $this->bodegaModel->errors();
            $this->db->transRollback();
            return $response->setJSON([
                'success' => false,
                'message' => 'Error al crear la Bodega.',
                'errors'  => $errorDetallado,
            ]);
        }

        $idBodega = $this->bodegaModel->getInsertID();

        /*
        |--------------------------------------------------------------------------
        | AUDITORÍA → CREACIÓN
        |--------------------------------------------------------------------------
        */
        $this->AuditoriaModel->logAction(
            $userSesion,
            'bodega',
            $idBodega,
            'REGISTRO',
            json_encode([
                'accion' => 'CREACION',
                'id_bodega' => $idBodega,
                'bodega' => $nombre,
                'mensaje' => 'Bodega creada correctamente'
            ], JSON_UNESCAPED_UNICODE)
        );

        $this->db->transComplete();

        return $response->setJSON([
            'success' => true,
            'message' => 'Bodega creada correctamente.'
        ]);
    }

    public function actualizar($id = null)
    {
            $response   = service('response');
            $userSesion = session()->get('id_usuario') ?? (int) env('DEFAULT_USER_ID');

            $id = $id ?? $this->request->getPost('id_bodega');

            if (!$id) {
                return $response->setJSON([
                    'success' => false,
                    'message' => 'ID de Bodega no especificado.'
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Obtener registro (incluye eliminados para poder reactivar)
            |--------------------------------------------------------------------------
            */
            $bodega = $this->bodegaModel->withDeleted()->find($id);

            if (!$bodega) {
                return $response->setJSON([
                    'success' => false,
                    'message' => 'La Bodega no existe.'
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDACIONES
            |--------------------------------------------------------------------------
            */
            $rules = [
                'bodega'    => "required|max_length[100]|uniqueActiveBodegaName[id_bodega,{$id}]",
                'direccion' => "required|max_length[150]",
                'noTelefono' => "permit_empty|exact_length[8]|numeric",
            ];

            if (!$this->validate($rules, $this->bodegaModel->getValidationMessages())) {
                return $response->setJSON([
                    'success' => false,
                    'errors'  => $this->validator->getErrors()
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | PREPARACIÓN DE DATOS
            |--------------------------------------------------------------------------
            */
            $reactivar = $this->request->getPost('reactivar') === '1';
            
            $data = [
                'bodega'             => trim($this->request->getPost('bodega')),
                'direccion'          => trim($this->request->getPost('direccion')),
                'noTelefono'         => trim($this->request->getPost('noTelefono')),
                'id_estado'          => 1, // Siempre activo al actualizar o reactivar
                'esWhatsApp'         => (int) ($this->request->getPost('esWhatsApp') ?: 0),
                'updated_by_user_id' => $userSesion,
                'updated_at'         => date('Y-m-d H:i:s')
            ];

            $this->db->transStart();

            if ($reactivar && $bodega->deleted_at !== null) {
                /*
                |--------------------------------------------------------------------------
                | 🔁 CASO: REACTIVAR + ACTUALIZAR
                |--------------------------------------------------------------------------
                */
                $data['deleted_at'] = null;
                $data['deleted_by_user_id'] = null;

                // protect(false) permite modificar campos protegidos como deleted_at
                $this->bodegaModel->protect(false)->update($id, $data);
                
                $accionLog = 'REACTIVAR_ACTUALIZAR';
                $mensajeLog = 'Bodega reactivada y actualizada correctamente';
            } else {
                /*
                |--------------------------------------------------------------------------
                | ✏️ CASO: ACTUALIZACIÓN NORMAL
                |--------------------------------------------------------------------------
                */
                $this->bodegaModel->skipValidation(true)->update($id, $data);
                
                $accionLog = 'MODIFICACION';
                $mensajeLog = 'Bodega actualizada correctamente';
            }

            // 📌 AUDITORÍA UNIFICADA
            $this->AuditoriaModel->logAction(
                $userSesion,
                'bodega',
                $id,
                $accionLog,
                json_encode([
                    'accion'    => $accionLog,
                    'id_bodega' => $id,
                    'bodega'    => $data['bodega'],
                    'mensaje'   => $mensajeLog
                ], JSON_UNESCAPED_UNICODE)
            );

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return $response->setJSON([
                    'success' => false,
                    'message' => 'Error al procesar la actualización en la base de datos.'
                ]);
            }

            return $response->setJSON([
                'success' => true,
                'message' => $mensajeLog
            ]);
    }

    public function eliminar($id = null)
    {
        if (!$id) {
            return $this->response->setJSON(['success' => false, 'message' => 'ID no especificado.']);
        }
        
        $userSesion = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');

        // Registrar quién elimina antes de ejecutar el soft delete
        $this->bodegaModel->update($id, ['deleted_by_user_id' => $userSesion]);

        if ($this->bodegaModel->delete($id)) {
            try {
                $this->AuditoriaModel->logAction($userSesion, 'bodegas', $id, 'ELIMINACION', "Eliminación de bodega ID: $id");
            } catch (\Exception $e) {}

            return $this->response->setJSON(['success' => true, 'message' => 'Bodega eliminada correctamente.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Error al intentar eliminar la bodega.']);
    }
}