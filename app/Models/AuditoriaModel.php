<?php

namespace App\Models;

use CodeIgniter\Model;


class AuditoriaModel extends Model
{
    protected $table = 'auditorias';
    protected $primaryKey = 'id_auditoria';
    protected $useTimestamps = false; 
    protected $createdField = 'fecha_accion'; 
    protected $updatedField = null;          
    protected $deletedField = null;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $dateFormat = 'datetime';

    protected $allowedFields = [
        'id_usuario', 
        'nombre_tabla', 
        'id_registro_afectado', 
        'tipo_accion', 
        'ip_origen', 
        'detalle_cambio',
        'fecha_accion'
    ];

    protected $request;


    public function logAction(int $idUsuario, string $nombreTabla, int $idRegistroAfectado, string $tipoAccion, string $detalleCambio): bool
    {
        $ipOrigen = $this->request->getIPAddress();

        $data = [
            'id_usuario'           => $idUsuario,
            'nombre_tabla'         => $nombreTabla,
            'id_registro_afectado' => $idRegistroAfectado,
            'tipo_accion'          => $tipoAccion,
            'ip_origen'            => $ipOrigen,
            'detalle_cambio'       => $detalleCambio, 
            'fecha_accion'         => date('Y-m-d H:i:s')
        ];

        return $this->insert($data);
    }

    public function __construct()
    {
        parent::__construct();
        $this->request = \Config\Services::request();
    }
}