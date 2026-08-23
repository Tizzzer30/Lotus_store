<?php

$routes->get('/', 'Login::index');
$routes->post('login/autenticar', 'Login::autenticar');
$routes->get('login/salir', 'Login::salir');
$routes->get('dashboard', 'Login::dashboard');

$routes->get('productos', 'Productos::index');
$routes->get('productos/crear', 'Productos::crear');
$routes->post('productos/guardar', 'Productos::guardar');
$routes->get('productos/editar/(:num)', 'Productos::editar/$1');
$routes->post('productos/actualizar', 'Productos::actualizar');
$routes->get('productos/eliminar/(:num)', 'Productos::eliminar/$1');

$routes->get('categorias', 'Categorias::index');
$routes->get('categorias/crear', 'Categorias::crear');
$routes->post('categorias/guardar', 'Categorias::guardar');
$routes->get('categorias/editar/(:num)', 'Categorias::editar/$1');
$routes->post('categorias/actualizar', 'Categorias::actualizar');
$routes->get('categorias/eliminar/(:num)', 'Categorias::eliminar/$1');

$routes->get('catalogo', 'Catalogo::index');
$routes->get('catalogo/comprar', 'Catalogo::comprar');
$routes->post('catalogo/agregarAlCarrito', 'Catalogo::agregarAlCarrito');
$routes->post('catalogo/quitarDelCarrito/(:num)', 'Catalogo::quitarDelCarrito/$1');
$routes->post('catalogo/confirmarCompra', 'Catalogo::confirmarCompra');
$routes->get('catalogo/perfil', 'Catalogo::perfil');
$routes->post('catalogo/actualizarPerfil', 'Catalogo::actualizarPerfil');

$routes->get('registro', 'Usuarios::registro');
$routes->post('registro/guardar', 'Usuarios::guardarPublico');

$routes->get('usuarios', 'Usuarios::index');
$routes->get('usuarios/crear', 'Usuarios::crear');
$routes->get('clientes/crear', 'Usuarios::crearCliente');
$routes->post('usuarios/guardar', 'Usuarios::guardar');
$routes->post('clientes/guardar', 'Usuarios::guardarCliente');
$routes->get('usuarios/editar/(:num)', 'Usuarios::editar/$1');
$routes->post('usuarios/actualizar', 'Usuarios::actualizar');
$routes->get('usuarios/eliminar/(:num)', 'Usuarios::eliminar/$1');
