<?php

namespace App\Controllers;

use App\Models\ClientesModel;

class ClientesController extends BaseController
{
    public function index(): string
    {
        //instanciar la clase *Model = crear un objeto
        $clientes =new ClientesModel();
        //utilizar el metodo para seleccionar todos los datos
        //findAll() = select * from clientes; 
        $datos['datos'] = $clientes->findAll();
        //clientes es una vista a una pagina web  a la que el usuario ingresara
        return view('clientes',$datos);
    }
    public function agregarCliente()
    {
        //intanciar la clase clientesModel
        $clientes = new ClientesModel();
        // crear un array que reciba los datos del formulario
        $datos=[
            'cliente_id'=>$this->request->getPost('txt_id'),
            'nombre'=>$this->request->getPost('txt_nombre'),
            'apellido'=>$this->request->getPost('txt_apellido'),
            'fecha_nacimiento'=>$this->request->getPost('txt_fechanac'),
            'fecha_suscripcion'=>$this->request->getPost('txt_fechasus'),
            'correo_electronico'=>$this->request->getPost('txt_email'),
            'telefono_movil'=>$this->request->getPost('txt_telefono')
        ];
        //print_r($datos);
        $clientes->insert($datos);
        //ejecutar el metodo insert para agregar datos en la tabla
        // de la base de datos
        return $this->index();
    }
    public function eliminarCliente($id){
        //echo "Código seleccionado: ". $id;
        //crear un objeto de la clase ClientesModel
        $cliente = new ClientesModel();
        //ejecutar la eliminacion
        $cliente->delete($id); //delete from Clientes where id=?;
        return $this->index();
    }
    public function buscarCliente($codigo){
        echo "codigo seleccionado para busqueda: ". $codigo;
        $cliente = new ClientesModel();
        //select * from clientes where cliente_id=$codigo;
        $datos['datos']= $cliente->where('cliente_id',$codigo)->first();
        //enviar los datos al formulario
        return view('form_editar_cliente',$datos);
    }
    public function modificarCliente(){
        //crear un objeto de tipo AutoreModel = instanciar la clase de ClientesModel
        $cliente = new ClientesModel();
        $datos=[
            'nombre'=>$this->request->getPost('txt_nombre'),
            'apellido'=>$this->request->getPost('txt_apellido'),
            'fecha_nacimiento'=>$this->request->getPost('txt_fechanac'),
            'fecha_suscripcion'=>$this->request->getPost('txt_fechasus'),
            'correo_electronico'=>$this->request->getPost('txt_email'),
            'telefono_movil'=>$this->request->getPost('txt_telefono')
        ];
        //ejecutar los cambios en la tabla de la base de datos
        $codigo = $this->request->getPost('txt_id');
        //update(campo de condicion para actualizar, datos a actualizar)
        //update autores set............where codigo=$codigo
        $cliente->update($codigo,$datos);
        //llamar y ejecutar el metodo index que carga los datos
        return $this->index();
    }
    
}
