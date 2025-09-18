<?php

namespace App\Models;

use CodeIgniter\Model;

class SuscripcionesModel extends Model
{
    protected $table         = 'suscripciones';
    protected $primaryKey ='suscripcion_id';
    protected $allowedFields = [
        'suscripcion_id', 'cliente_id','pelicula_id' ,'fecha_suscripcion','fecha_finalizacion','precio',
    ];
    //protected $returnType    = \App\Entities\User::class;
    //protected $useTimestamps = true;
}