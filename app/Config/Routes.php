<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('clientes','ClientesController::index');
$routes->get('suscripciones','SuscripcionesController::index');
$routes->get('paises','PaisesController::index');
$routes->get('directores','DirectoresController::index');
$routes->get('peliculas','PeliculasController::index');
//('nombre de la ruta', 'nombre controlador::nombre del metodo')
$routes->post('agregar_cliente','ClientesController::agregarCliente');
$routes->post('agregar_suscripcion','SuscripcionesController::agregarSuscripcion');
$routes->post('agregar_pais','PaisesController::agregarPais');
$routes->post('agregar_director','DirectoresController::agregarDirector');
$routes->post('agregar_pelicula','PeliculasController::agregarPelicula');
//eliminar
$routes->get('eliminar_cliente/(:num)','ClientesController::eliminarCliente/$1');
$routes->get('eliminar_pais/(:num)','PaisesController::eliminarPais/$1');
$routes->get('eliminar_director/(:num)','DirectoresController::eliminarDirector/$1');
$routes->get('eliminar_pelicula/(:num)','PeliculasController::eliminarPelicula/$1');
$routes->get('eliminar_suscripcion/(:num)','SuscripcionesController::eliminarSuscripcion/$1');
//buscar
$routes->get('buscar_cliente/(:num)','ClientesController::buscarCliente/$1');
$routes->get('buscar_pais/(:num)','PaisesController::buscarPais/$1');
$routes->get('buscar_director/(:num)','DirectoresController::buscarDirector/$1');
$routes->get('buscar_pelicula/(:num)','PeliculasController::buscarPelicula/$1');
$routes->get('buscar_suscripcion/(:num)','SuscripcionesController::buscarSuscripcion/$1');
//modificar
$routes->post('modificar_cliente','ClientesController::modificarCliente');
$routes->post('modificar_pais','PaisesController::modificarPais');
$routes->post('modificar_director','DirectoresController::modificarDirector');
$routes->post('modificar_pelicula','PeliculasController::modificarPelicula');
$routes->post('modificar_suscripcion','SuscripcionesController::modificarSuscripcion');