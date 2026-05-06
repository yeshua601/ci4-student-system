<?php

namespace Config;

$routes = Services::routes();

// API Routes - Individual routes (more reliable)
$routes->get('api/students', 'Api\Students::index');
$routes->get('api/students/(:num)', 'Api\Students::show/$1');
$routes->post('api/students', 'Api\Students::create');
$routes->put('api/students/(:num)', 'Api\Students::update/$1');
$routes->delete('api/students/(:num)', 'Api\Students::delete/$1');

$routes->get('/', 'Home::index');