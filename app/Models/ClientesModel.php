<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientesModel extends Model
{
    protected $table         = 'clientes';
    protected $primaryKey ='cliente_id';
    protected $allowedFields = [
        'cliente_id', 'nombre','apellido' ,'fecha_nacimiento','fecha_suscripcion','correo_electronico','telefono_movil',
    ];
    //protected $returnType    = \App\Entities\User::class;
    //protected $useTimestamps = true;
}