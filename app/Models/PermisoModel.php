<?php namespace App\Models;

use CodeIgniter\Model;

class PermisoModel extends BaseModel
{
    protected $table      = 'permisos';
    protected $primaryKey = 'id_permiso';

    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'nombre_permiso',  
        'deleted_by_user_id'
    ];

    protected $validationRules = [
        'id_permiso'     => 'permit_empty|is_natural_no_zero',
        'nombre_permiso' => 'required|min_length[3]|max_length[45]|is_unique[permisos.nombre_permiso,id_permiso,{id_permiso}]',
    ];
    
    protected $validationMessages = [
        'nombre_permiso' => [
            'required' => 'El nombre del permiso es obligatorio.',
            'min_length' => 'El nombre debe tener al menos 3 caracteres.',
            'max_length' => 'El nombre no puede exceder los 45 caracteres.',
            'is_unique' => 'Este nombre de permiso ya existe.',
        ]
    ];
}