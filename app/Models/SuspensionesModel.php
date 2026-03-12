<?php

namespace App\Models;

use CodeIgniter\Model;

class SuspensionesModel extends BaseModel
{
    protected $table      = 'bodega';
    protected $primaryKey = 'id_bodega';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;
    
    protected $allowedFields = [
        'bodega', 
        'direccion', 
        'noTelefono', 
        'id_estado', 
        'esWhatsApp',
        'created_by_user_id', 
        'updated_by_user_id', 
        'deleted_by_user_id',
        'deleted_at'
    ];

    protected $useTimestamps = true; 
    protected $dateFormat = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
    


    protected $validationRules = [
        'id_bodega'  => 'permit_empty|numeric',
        'bodega'     => 'required|max_length[100]|uniqueActiveBodegaName[id_bodega]',
        'direccion'  => 'required|max_length[150]',
        'noTelefono' => 'permit_empty|exact_length[8]|numeric', 
    ];

    protected $validationMessages = [
        'bodega' => [
            'required'   => 'El nombre de la bodega es obligatorio.',
            'max_length' => 'El nombre de la bodega no puede exceder los 150 caracteres.',
            'uniqueActiveBodegaName' => 'Ya existe una bodega con este nombre.'
        ],
        'direccion' => [
            'required'   => 'La dirección es obligatoria.',
            'max_length' => 'La dirección no puede exceder los 150 caracteres.'
        ],
        'noTelefono' => [
            'exact_length' => 'El número de teléfono debe tener exactamente 8 dígitos.',
            'numeric'      => 'El teléfono solo debe contener números.'
        ],
        'id_bodega' => [
            'numeric' => 'El ID de la bodega debe ser un valor numérico.'
        ]
    ];
}