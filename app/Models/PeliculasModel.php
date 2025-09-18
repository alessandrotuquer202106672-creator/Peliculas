<?php

namespace App\Models;

use CodeIgniter\Model;

class PeliculasModel extends Model
{
    protected $table         = 'peliculas';
    protected $primaryKey ='pelicula_id';
    protected $allowedFields = [
        'pelicula_id', 'titulo','fecha_estreno','duracion_minutos','director_id',
    ];
    //protected $returnType    = \App\Entities\User::class;
    //protected $useTimestamps = true;
}