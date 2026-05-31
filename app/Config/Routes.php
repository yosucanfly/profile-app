<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('users',                'UserController::index');
$routes->get('users/create',         'UserController::create');
$routes->post('users/store',         'UserController::store');
$routes->get('users/(:num)',         'UserController::show/$1');
$routes->post('users/delete/(:num)', 'UserController::delete/$1');