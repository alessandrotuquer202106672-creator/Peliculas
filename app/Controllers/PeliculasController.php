<?php

namespace App\Controllers;

use App\Models\PeliculasModel;

class PeliculasController extends BaseController
{
    public function index(): string
    {
        //instanciar la clase *Model = crear un objeto
        $peliculas =new PeliculasModel();
        //utilizar el metodo para seleccionar todos los datos
        //findAll() = select * from Paises; 
        $datos['datos'] = $peliculas->findAll();
        //Paises es una vista a una pagina web  a la que el usuario ingresara
        return view('peliculas',$datos);
    }
    public function agregarPelicula()
    {
        //intanciar la clase PeliculasModel
        $peliculas = new PeliculasModel();
        // crear un array que reciba los datos del formulario
        $datos=[
            'pelicula_id'=>$this->request->getPost('txt_id'),
            'titulo'=>$this->request->getPost('txt_titulo'),
            'fecha_estreno'=>$this->request->getPost('txt_estreno'),
            'duracion_minutos'=>$this->request->getPost('txt_duracion'),
            'director_id'=>$this->request->getPost('txt_direcid')
            
        ];
        //print_r($datos);
        $peliculas->insert($datos);
        //ejecutar el metodo insert para agregar datos en la tabla
        // de la base de datos
        return $this->index();
    }
    public function eliminarPelicula($id){
        //echo "Código seleccionado: ". $id;
        //crear un objeto de la clase PaisesModel
        $pelicula = new PeliculasModel();
        //ejecutar la eliminacion
        $pelicula->delete($id); //delete from paises where id=?;
        return $this->index();
    }
    public function buscarPelicula($codigo){
        echo "codigo seleccionado para busqueda: ". $codigo;
        $pelicula = new PeliculasModel();
        //select * from clientes where pais_id=$codigo;
        $datos['datos']= $pelicula->where('pelicula_id',$codigo)->first();
        //enviar los datos al formulario
        return view('form_editar_pelicula',$datos);
    }
    public function modificarPelicula(){
        //crear un objeto de tipo AutoreModel = instanciar la clase de PaisesModel
        $pelicula = new PeliculasModel();
        $datos=[
            'titulo'=>$this->request->getPost('txt_titulo'),
            'fecha_estreno'=>$this->request->getPost('txt_estreno'),
            'duracion_minutos'=>$this->request->getPost('txt_duracion'),
            'director_id'=>$this->request->getPost('txt_direcid')
        ];
        //ejecutar los cambios en la tabla de la base de datos
        $codigo = $this->request->getPost('txt_id');
        //update(campo de condicion para actualizar, datos a actualizar)
        //update autores set............where codigo=$codigo
        $pelicula->update($codigo,$datos);
        //llamar y ejecutar el metodo index que carga los datos
        return $this->index();
    }
    
}
