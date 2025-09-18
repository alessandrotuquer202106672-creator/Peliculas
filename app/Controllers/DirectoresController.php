<?php

namespace App\Controllers;

use App\Models\DirectoresModel;

class DirectoresController extends BaseController
{
    public function index(): string
    {
        //instanciar la clase *Model = crear un objeto
        $director =new DirectoresModel();
        //utilizar el metodo para seleccionar todos los datos
        //findAll() = select * from Paises; 
        $datos['datos'] = $director->findAll();
        //Paises es una vista a una pagina web  a la que el usuario ingresara
        return view('directores',$datos);
    }
    public function agregarDirector()
    {
        //intanciar la clase DirectoresModel
        $director = new DirectoresModel();
        // crear un array que reciba los datos del formulario
        $datos=[
            'director_id'=>$this->request->getPost('txt_id'),
            'nombre'=>$this->request->getPost('txt_nombre'),
            'apellido'=>$this->request->getPost('txt_apellido'),
            'pais_id'=>$this->request->getPost('txt_paisid')
        ];
        //print_r($datos);
        $director->insert($datos);
        //ejecutar el metodo insert para agregar datos en la tabla
        // de la base de datos
        return $this->index();
    }
    public function eliminarDirector($id){
        //echo "Código seleccionado: ". $id;
        //crear un objeto de la clase DirectoresModel
        $director = new DirectoresModel();
        //ejecutar la eliminacion
        $director->delete($id); //delete from paises where id=?;
        return $this->index();
    }
    public function buscarDirector($codigo){
        echo "codigo seleccionado para busqueda: ". $codigo;
        $director = new DirectoresModel();
        //select * from clientes where pais_id=$codigo;
        $datos['datos']= $director->where('director_id',$codigo)->first();
        //enviar los datos al formulario
        return view('form_editar_director',$datos);
    }
    public function modificarDirector(){
        //crear un objeto de tipo AutoreModel = instanciar la clase de DirectoresModel
        $director = new DirectoresModel();
        $datos=[
            'nombre'=>$this->request->getPost('txt_nombre'),
            'apellido'=>$this->request->getPost('txt_apellido'),
            'pais_id'=>$this->request->getPost('txt_paisid')
        ];
        //ejecutar los cambios en la tabla de la base de datos
        $codigo = $this->request->getPost('txt_id');
        //update(campo de condicion para actualizar, datos a actualizar)
        //update autores set............where codigo=$codigo
        $director->update($codigo,$datos);
        //llamar y ejecutar el metodo index que carga los datos
        return $this->index();
    }
    
}
