<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */



$routes->group('', function($routes) { 
    $routes->get('/', 'Sesion::index', ['as' => 'sesion']);
    $routes->post('inicio_sesion', 'Sesion::inicio_sesion');
    $routes->get('cerrar_sesion', 'Sesion::cerrar_sesion');
});

$routes->group('tablero', function($routes) {
    $routes->get('/', 'Tablero::index'); 

  /** Rutas de Bodegas **/
    $routes->group('bodega', function($routes) {
        $routes->get('/', 'Bodega::registro', ['as' => 'bodega_registro']);
        $routes->get('obtener_datos_dt', 'Bodega::obtener_datos_dt');
        $routes->get('obtener_total_bodegas', 'Bodega::obtener_total_bodegas');
        $routes->get('obtener_total_bodegas_eliminadas', 'Bodega::obtener_total_bodegas_eliminadas');
        $routes->post('guardar', 'Bodega::guardar');
        $routes->post('actualizar/(:num)', 'Bodega::actualizar/$1');
        $routes->post('eliminar/(:num)', 'Bodega::eliminar/$1');
    });
     /** Rutas de suspensiones **/
    $routes->group('suspensiones', function($routes) {
        $routes->get('/', 'Suspensiones::registro', ['as' => 'suspensiones_registro']);
        $routes->get('obtener_datos_dt', 'Suspensiones::obtener_datos_dt');
        $routes->get('obtener_total_suspensiones', 'Suspensiones::obtener_total_suspensiones');
        $routes->get('obtener_total_suspensiones_eliminadas', 'Suspensiones::obtener_total_suspensiones_eliminadas');
        $routes->post('guardar', 'Suspensiones::guardar');
        $routes->post('actualizar/(:num)', 'Suspensiones::actualizar/$1');
        $routes->post('eliminar/(:num)', 'Suspensiones::eliminar/$1');
    });

    $routes->group('usuarios',  function($routes) {
        $routes->get('/', 'Usuarios::registro', ['as' => 'usuarios_registro','filter' => 'permission:usuarios,ver']);
        $routes->post('guardar', 'Usuarios::guardar', ['as' => 'usuarios_guardar','filter' => 'permission:usuarios,crear']);
        $routes->post('eliminar/(:num)', 'Usuarios::eliminar/$1', ['as' => 'usuarios_eliminar','filter' => 'permission:usuarios,eliminar']);
        $routes->post('actualizar/(:num)', 'Usuarios::actualizar/$1', ['as' => 'usuarios_actualizar','filter' => 'permission:usuarios,editar']);
        $routes->get('obtener_datos_dt', 'Usuarios::obtener_datos_dt');
        $routes->get('obtener_total_usuarios', 'Usuarios::obtener_total_usuarios');
        $routes->get('obtener_total_usuarios_activos', 'Usuarios::obtener_total_usuarios_activos');
        $routes->get('obtener_total_usuarios_inactivos', 'Usuarios::obtener_total_usuarios_inactivos');
        $routes->get('obtener_total_usuarios_eliminados', 'Usuarios::obtener_total_usuarios_eliminados');
        $routes->post('actualizar_estado_usuario/(:any)', 'Usuarios::actualizar_estado_usuario/$1');
    });
    /**           Ruta de Roles              **/      
    $routes->group('roles', function($routes) {
        $routes->get('/', 'Roles::registro', ['as' => 'roles_registro','filter' => 'permission:roles,ver']);
        $routes->get('obtener_datos_dt', 'Roles::obtener_datos_dt');
        $routes->get('obtener_total_roles', 'Roles::obtener_total_roles');
        $routes->post('guardar', 'Roles::guardar', ['as' => 'roles_guardar','filter' => 'permission:roles,crear']);
        $routes->post('actualizar/(:num)', 'Roles::actualizar/$1', ['as' => 'roles_actualizar','filter' => 'permission:roles,editar']);
        $routes->post('eliminar/(:num)', 'Roles::eliminar/$1', ['as' => 'roles_eliminar','filter' => 'permission:roles,eliminar']);
    });
    /**           Ruta de modulos              **/  
    $routes->group('modulos', function($routes) {
        $routes->get('/', 'Modulos::registro', ['as' => 'modulos_registro','filter' => 'permission:modulos,ver']);
        $routes->get('obtener_datos_dt', 'Modulos::obtener_datos_dt');
        $routes->get('obtener_total_modulos', 'Modulos::obtener_total_modulos');
        $routes->get('obtener_total_modulos_eliminados', 'Modulos::obtener_total_modulos_eliminados');
        $routes->post('guardar', 'Modulos::guardar', ['as' => 'modulos_guardar','filter' => 'permission:modulos,crear']);
        $routes->post('actualizar/(:num)', 'Modulos::actualizar/$1', ['as' => 'modulos_actualizar','filter' => 'permission:modulos,editar']);
        $routes->post('eliminar/(:num)', 'Modulos::eliminar/$1', ['as' => 'modulos_eliminar','filter' => 'permission:modulos,eliminar']);
    });
    /**           Ruta de permisos               **/  
    $routes->group('permisos', function($routes) {
        $routes->get('/', 'Permisos::registro', ['as' => 'permisos_registro','filter' => 'permission:permisos,ver']);
        $routes->get('obtener_datos_dt', 'Permisos::obtener_datos_dt');
        $routes->get('obtener_total_permiso', 'Permisos::obtener_total_permiso');
        $routes->post('guardar', 'Permisos::guardar', ['as' => 'permisos_guardar','filter' => 'permission:permisos,crear']);
        $routes->post('actualizar/(:num)', 'Permisos::actualizar/$1', ['as' => 'permisos_actualizar','filter' => 'permission:permisos,editar']);
        $routes->post('eliminar/(:num)', 'Permisos::eliminar/$1', ['as' => 'permisos_eliminar','filter' => 'permission:permisos,eliminar']);
    });
    /**            Ruta de permisos Roles              **/  
    $routes->group('permisos_roles', ['filter' => 'permission:Permisos por Rol,ver'],function($routes) {
        $routes->get('/', 'PermisosRoles::registro', ['as' => 'permisos_roles_registro']);
        $routes->get('obtener_datos_permisos', 'PermisosRoles::obtener_datos_permisos');
        $routes->get('obtener_permisos_rol/(:num)', 'PermisosRoles::obtener_permisos_rol/$1');
        $routes->post('guardar', 'PermisosRoles::guardar',['filter' => 'permission:Permisos por Rol,crear']);
    });
    /**           Rutas del Perfil de usuarios             **/  
    $routes->group('perfil_usuario', function($routes) {
        $routes->get('/', 'PerfilUsuario::perfil_usuario', ['as' => 'perfil_usuario']);
        $routes->get('obtenerDatosUsuarioAjax', 'PerfilUsuario::obtenerDatosUsuarioAjax');
    });
});