<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
// API Routes
$routes->get('api/v1/orders', 'Api\Orders::index');
$routes->get('api/v1/orders/(:num)', 'Api\Orders::show/$1');

// Cart
$routes->get('cart', 'Cart::index');
