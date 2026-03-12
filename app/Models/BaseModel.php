<?php

namespace App\Models;
use CodeIgniter\Model;

abstract class BaseModel extends Model
{
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';
    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at'; 
    protected $beforeInsert = ['setCreatedFields', 'unsetUpdatedAt'];
    protected $beforeUpdate = ['setUpdatedFields'];
    protected $beforeDelete = ['setDeletedFields']; 

    protected function unsetUpdatedAt(array $data)
    {
        if (isset($data['data'][$this->updatedField])) {
            unset($data['data'][$this->updatedField]);
        }
        
        return $data;
    }

    protected function setCreatedFields(array $data)
    {
        $userId = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID'); 
        $data['data']['created_by_user_id'] = $userId;

        $fields = $this->db->getFieldNames($this->table);

        if (in_array('is_active', $fields) && !isset($data['data']['is_active'])) {
            $data['data']['is_active'] = 1;
        }
        
        return $data;
    }

    protected function setUpdatedFields(array $data)
    {
        $userId = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');
        $data['data']['updated_by_user_id'] = $userId;
        
        return $data;
    }
    
    protected function setDeletedFields(array $data)
    {
        $userId = session()->get('id_usuario') ?? (int)env('DEFAULT_USER_ID');

        $data['data']['deleted_by_user_id'] = $userId;
        $fields = $this->db->getFieldNames($this->table);

        if (in_array('is_active', $fields)) {
            $data['data']['is_active'] = 0; 
        }
        
        return $data;
    }

    protected $returnType    = 'array';
    protected $skipValidation = false;
}

