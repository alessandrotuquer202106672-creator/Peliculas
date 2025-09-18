<?php

namespace App\Controllers;

use App\Models\PaisesModel;

class PaisesController extends BaseController
{
    public function index(): string
    {
        //instanciar la clase *Model = crear un objeto
        $paises =new PaisesModel();
        //utilizar el metodo para seleccionar todos los datos
        //findAll() = select * from Paises; 
        $datos['datos'] = $paises->findAll();
        //Paises es una vista a una pagina web  a la que el usuario ingresara
        return view('paises',$datos);
    }
    public function agregarPais()
    {
        //intanciar la clase PaisesModel
        $paises = new PaisesModel();
        // crear un array que reciba los datos del formulario
        $datos=[
            'pais_id'=>$this->request->getPost('txt_id'),
            'nombre'=>$this->request->getPost('txt_nombre')
            
        ];
        //print_r($datos);
        $paises->insert($datos);
        //ejecutar el metodo insert para agregar datos en la tabla
        // de la base de datos
        return $this->index();
    }
    public function eliminarPais($id){
        //echo "Código seleccionado: ". $id;
        //crear un objeto de la clase PaisesModel
        $pais = new PaisesModel();
        //ejecutar la eliminacion
        $pais->delete($id); //delete from paises where id=?;
        return $this->index();
    }
    public function buscarPais($codigo){
        echo "codigo seleccionado para busqueda: ". $codigo;
        $pais = new PaisesModel();
        //select * from clientes where pais_id=$codigo;
        $datos['datos']= $pais->where('pais_id',$codigo)->first();
        //enviar los datos al formulario
        return view('form_editar_pais',$datos);
    }
    public function modificarPais(){
        //crear un objeto de tipo AutoreModel = instanciar la clase de PaisesModel
        $pais = new PaisesModel();
        $datos=[
            'nombre'=>$this->request->getPost('txt_nombre')
        ];
        //ejecutar los cambios en la tabla de la base de datos
        $codigo = $this->request->getPost('txt_id');
        //update(campo de condicion para actualizar, datos a actualizar)
        //update autores set............where codigo=$codigo
        $pais->update($codigo,$datos);
        //llamar y ejecutar el metodo index que carga los datos
        return $this->index();
    }
    
}
