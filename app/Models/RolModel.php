<?php namespace App\Models;

use CodeIgniter\Model;
class RolModel extends BaseModel
{
    protected $table      = 'roles';
    protected $primaryKey = 'id_rol';
    protected $useAutoIncrement = true; 

    protected $allowedFields = [
        'nombre_rol',
        'deleted_by_user_id'
    ]; 
    
    protected $validationRules = [
        'nombre_rol' => 'required|min_length[3]|max_length[50]|is_unique[roles.nombre_rol,id_rol,{id_rol}]',
        'id_rol'     => 'permit_empty',
    ];

    protected $validationMessages = [
        'nombre_rol' => [
            'required'   => 'El nombre del rol es obligatorio.',
            'min_length' => 'El nombre debe tener al menos 3 caracteres.',
            'max_length' => 'El nombre no debe exceder los 50 caracteres.',
            'is_unique'  => 'El campo de rol debe ser único. Ya existe un rol con este nombre.',
        ],
    ];

    public function rolAsignado(int $rolId): bool
    {
        $count = $this->db->table('usuarios_roles')
                        ->where('id_rol', $rolId)
                        ->countAllResults();

        return $count > 0;
    }

    public function softDeleteWithUser(int $id, int $userId): bool
    {
        $this->update($id, ['deleted_by_user_id' => $userId]);
        return $this->delete($id); 
    }
    
}