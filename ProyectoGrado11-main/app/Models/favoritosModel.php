<?php

namespace App\Models;

use CodeIgniter\Model;

class FavoritoModel extends Model
{
    protected $table = 'favoritos';
    protected $primaryKey = 'id_favorito';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_usuario',
        'nombre_maquinaria',
        'descripcion',
        'fecha_guardado'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'id_usuario' => 'required|integer',
        'nombre_maquinaria' => 'required|min_length[3]',
        'descripcion' => 'required|min_length[5]'
    ];
}