<?php namespace App\Models;

use CodeIgniter\Model;

class UsuarioRolModel extends Model
{
    protected $table = 'usuarios_roles';
    protected $primaryKey = null;
    protected $useAutoIncrement = false;
    protected $allowedFields = ['id_usuario', 'id_rol'];
}