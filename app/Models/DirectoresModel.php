<?php

namespace App\Models;

use CodeIgniter\Model;

class DirectoresModel extends Model
{
    protected $table         = 'directores';
    protected $primaryKey ='director_id';
    protected $allowedFields = [
        'director_id', 'nombre','apellido' ,'pais_id',
    ];
    //protected $returnType    = \App\Entities\User::class;
    //protected $useTimestamps = true;
}