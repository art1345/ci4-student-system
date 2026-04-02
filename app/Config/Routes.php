<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('student','Student::index');
$routes->get('student/create','Student::create');
$routes->get('student/store','Student::store');
$routes->get('student/edit/(:num)','Student::edit/$1');
$routes->get('student/update/(:num)','Student::update/$1');
$routes->get('student/detele/(:num)','Student::delete/$1');
$routes->get('api/studentapi', 'Api\StudentApi::index');

