<?php

namespace App\Controllers;

use App\Models\SuscripcionesModel;

class SuscripcionesController extends BaseController
{
    public function index(): string
    {
        //instanciar la clase AutoresModel = crear un objeto
        $suscripciones =new SuscripcionesModel();
        //utilizar el metodo para seleccionar todos los datos
        //findAll() = select * from autores; 
        $datos['datos'] = $suscripciones->findAll();
        //autores es una vista a una pagina web  a la que el usuario ingresara
        return view('suscripciones',$datos);
    }
    public function agregarSuscripcion()
    {
        //intanciar la clase AutoresModel
        $suscripcion = new SuscripcionesModel();
        // crear un array que reciba los datos del formulario
        $datos=[
            'suscripcion_id'=>$this->request->getPost('txt_id'),
            'cliente_id'=>$this->request->getPost('txt_clienteid'),
            'pelicula_id'=>$this->request->getPost('txt_peliculaid'),
            'fecha_suscripcion'=>$this->request->getPost('txt_fechasus'),
            'fecha_finalizacion'=>$this->request->getPost('txt_fechafinal'),
            'precio'=>$this->request->getPost('txt_precio')
            
        ];
        //print_r($datos);
        $suscripcion->insert($datos);
        //ejecutar el metodo insert para agregar datos en la tabla
        // de la base de datos
        return $this->index();
    }
    
    public function eliminarSuscripcion($id){
        //echo "Código seleccionado: ". $id;
        //crear un objeto de la clase PaisesModel
        $suscripcion = new SuscripcionesModel();
        //ejecutar la eliminacion
        $suscripcion->delete($id); //delete from paises where id=?;
        return $this->index();
    }
    public function buscarSuscripcion($codigo){
        echo "codigo seleccionado para busqueda: ". $codigo;
        $suscripcion = new SuscripcionesModel();
        //select * from clientes where pais_id=$codigo;
        $datos['datos']= $suscripcion->where('suscripcion_id',$codigo)->first();
        //enviar los datos al formulario
        return view('form_editar_suscripcion',$datos);
    }
    public function modificarSuscripcion(){
        //crear un objeto de tipo AutoreModel = instanciar la clase de PaisesModel
        $suscripcion = new SuscripcionesModel();
        $datos=[
            'cliente_id'=>$this->request->getPost('txt_clienteid'),
            'pelicula_id'=>$this->request->getPost('txt_peliculaid'),
            'fecha_suscripcion'=>$this->request->getPost('txt_fechasus'),
            'fecha_finalizacion'=>$this->request->getPost('txt_fechafinal'),
            'precio'=>$this->request->getPost('txt_precio')
        ];
        //ejecutar los cambios en la tabla de la base de datos
        $codigo = $this->request->getPost('txt_id');
        //update(campo de condicion para actualizar, datos a actualizar)
        //update autores set............where codigo=$codigo
        $suscripcion->update($codigo,$datos);
        //llamar y ejecutar el metodo index que carga los datos
        return $this->index();
    }
    
}