<?php namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends BaseModel
{
    protected $table      = 'usuarios';
    protected $primaryKey = 'id_usuario';

    protected $allowedFields = [
        'nombre', 
        'correo_electronico', 
        'contrasena',
        'sexo',
        'is_active',
        'deleted_by_user_id',
        'last_login_at',
    ];
    protected $beforeUpdate = ['hashPassword', 'setUpdatedFields'];
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['contrasena'])) {
            $data['data']['contrasena'] = password_hash($data['data']['contrasena'], PASSWORD_DEFAULT);
        }

        return $data;
    }

    protected $validationRules = [
        'nombre'            => 'required|min_length[3]|max_length[255]',
        'correo_electronico'=> 'required|valid_email|is_unique[usuarios.correo_electronico,id_usuario,{id_usuario_hidden}]|max_length[100]',
        'contrasena'        => 'required|min_length[6]|max_length[255]',
        'sexo'              => 'required'
    ];

    protected $validationMessages = [
        'nombre' => [
            'required'   => 'El nombre es obligatorio.',
            'min_length' => 'El nombre debe tener al menos 3 caracteres.',
            'max_length' => 'El nombre no debe exceder los 255 caracteres.',
        ],
        'correo_electronico' => [
            'required'   => 'El correo electrónico es obligatorio.',
            'valid_email'=> 'Debe ser una dirección de correo válida.',
            'is_unique'  => 'Este correo electrónico ya está registrado.',
            'max_length' => 'El correo no debe exceder los 100 caracteres.',
        ],
        'contrasena' => [
            'required'   => 'La contraseña es obligatoria.',
            'min_length' => 'La contraseña debe tener al menos 6 caracteres.',
            'max_length' => 'La contraseña no debe exceder los 255 caracteres.',
        ],
        'sexo' => [
            'required'   => 'La sexo es obligatorio.',
        ],
    ];
}