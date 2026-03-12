<?php

namespace App\Models;

use CodeIgniter\Model;
class ModuloModel extends BaseModel
{
    protected $table      = 'modulos';
    protected $primaryKey = 'id_modulo';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'nombre_modulo',
        'deleted_by_user_id',
    ];


    protected $useTimestamps = true; 

    protected $dateFormat = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
    

    protected $validationRules    = [
        'nombre_modulo' => 'required|max_length[100]|is_unique[modulos.nombre_modulo]',
    ];
    protected $validationMessages = [
        'nombre_modulo' => [
            'required'   => 'El nombre del módulo es obligatorio.',
            'min_length' => 'El nombre del módulo debe tener al menos 3 caracteres.',
            'max_length' => 'El nombre del módulo no debe exceder los 100 caracteres.',
            'is_unique'  => 'Ya existe un módulo con este nombre.'
        ]
    ];
}