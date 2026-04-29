<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'CourseController::dashboard');
$routes->get('dashboard', 'CourseController::dashboard');

$routes->group('courses', function($routes) {
    $routes->get('/', 'CourseController::index');
    $routes->get('create', 'CourseController::create');
    $routes->post('store', 'CourseController::store');
    $routes->get('edit/(:num)', 'CourseController::edit/$1');
    $routes->post('update/(:num)', 'CourseController::update/$1');
    $routes->post('delete/(:num)', 'CourseController::delete/$1');
});

