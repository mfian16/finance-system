<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', function () {
    return redirect()->to('/login');
});

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], function ($routes) {

    $routes->get('/dashboard', 'DashboardController::index');    

    $routes->group('', ['filter' => 'role:Admin'], function ($routes) {
        $routes->get('/categories', 'CategoryController::index');
        $routes->get('/categories/create', 'CategoryController::create');
        $routes->post('/categories/store', 'CategoryController::store');
        $routes->get('/categories/edit/(:num)', 'CategoryController::edit/$1');
        $routes->post('/categories/update/(:num)', 'CategoryController::update/$1');
        $routes->get('/categories/delete/(:num)', 'CategoryController::delete/$1');

        $routes->get('/transactions', 'TransactionController::index');
        $routes->get('/transactions/create', 'TransactionController::create');
        $routes->post('/transactions/store', 'TransactionController::store');
        $routes->get('/transactions/edit/(:num)', 'TransactionController::edit/$1');
        $routes->post('/transactions/update/(:num)', 'TransactionController::update/$1');
        $routes->get('/transactions/delete/(:num)', 'TransactionController::delete/$1');

        $routes->get('/users', 'UserController::index');
        $routes->get('/users/create', 'UserController::create');
        $routes->post('/users/store', 'UserController::store');
        $routes->get('/users/edit/(:num)', 'UserController::edit/$1');
        $routes->post('/users/update/(:num)', 'UserController::update/$1');
        $routes->get('/users/delete/(:num)', 'UserController::delete/$1');
    });

    $routes->get('/reports', 'ReportController::index');
    $routes->get('/reports/export-pdf', 'ReportController::exportPdf');
    $routes->get('/reports/export-excel', 'ReportController::exportExcel');
});
