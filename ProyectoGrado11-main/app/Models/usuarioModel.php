<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'nombre',
        'apellido',
        'correo',
        'contrasena',
        'rol',
        'estado'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'nombre'     => 'required|min_length[3]',
        'apellido'   => 'required|min_length[3]',
        'correo'     => 'required|valid_email|is_unique[usuarios.correo]',
        'contrasena' => 'required|min_length[8]',
        'rol'        => 'required'
    ];
}    