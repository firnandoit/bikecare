<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->group('bikes', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'BikeController::index');
    $routes->post('store', 'BikeController::store');
    $routes->get('show/(:num)', 'BikeController::show/$1');
});

$routes->group('components', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'ComponentController::index');
    $routes->post('store', 'ComponentController::store');
});

$routes->group('activities', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'ActivityController::index');
    $routes->post('store', 'ActivityController::store');
});

// Admin Only Routes
$routes->group('users', ['filter' => ['auth', 'role:1']], function($routes) {
    $routes->get('/', 'UserController::index');
    $routes->post('update-role', 'UserController::updateRole');
});

// Admin Only Routes
$routes->group('settings', ['filter' => ['auth', 'role:1']], function($routes) {
    $routes->get('/', 'SettingController::index');
    $routes->post('update', 'SettingController::update');
});

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::processLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::processRegister');
$routes->get('/logout', 'AuthController::logout');

$routes->group('api', function($routes) {
    $routes->post('login', 'Api\AuthController::login');
    $routes->post('register', 'Api\AuthController::register');
    
    $routes->get('dashboard/(:num)', 'Api\DashboardController::index/$1');
    $routes->get('dashboard', 'Api\DashboardController::index');

    $routes->resource('bikes', ['controller' => 'Api\BikeController']);
    $routes->get('bikes/user/(:num)', 'Api\BikeController::index/$1');
    
    $routes->resource('components', ['controller' => 'Api\ComponentController']);
    $routes->get('components/bike/(:num)', 'Api\ComponentController::index/$1');
    
    $routes->resource('activities', ['controller' => 'Api\ActivityController']);
    $routes->get('activities/bike/(:num)', 'Api\ActivityController::index/$1');
    
    // Strava Endpoints
    $routes->group('strava', function($routes) {
        $routes->get('connect', 'Api\StravaController::connect');
        $routes->get('callback', 'Api\StravaController::callback');
        $routes->post('sync', 'Api\StravaController::sync');
    });
});
