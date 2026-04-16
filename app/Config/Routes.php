<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Make sure your new routes are inside the filter group!
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('profile', 'ProfileController::show'); 
    $routes->get('profile/edit', 'ProfileController::edit'); 
    $routes->post('profile/update', 'ProfileController::update'); 
});

// Authentication Routes (Everyone can see these)
$routes->get('register', 'AuthController::register');
$routes->post('register/store', 'AuthController::store');
$routes->get('login', 'AuthController::login');
$routes->post('login/auth', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

// Profile Routes (Only for logged-in users) [cite: 60]
$routes->get('profile', 'ProfileController::show');
$routes->get('profile/edit', 'ProfileController::edit');
$routes->post('profile/update', 'ProfileController::update');