<?php

$routes->get('/', 'Dashboard::index');

$routes->get('products',               'Products::index');
$routes->get('products/new',           'Products::new');
$routes->post('products',              'Products::create');
$routes->get('products/(:num)/edit',   'Products::edit/$1');
$routes->post('products/(:num)',       'Products::update/$1');
$routes->post('products/(:num)/delete','Products::delete/$1');

$routes->get('users',               'Users::index');
$routes->get('users/new',           'Users::new');
$routes->post('users',              'Users::create');
$routes->get('users/(:num)/edit',   'Users::edit/$1');
$routes->post('users/(:num)',       'Users::update/$1');
$routes->post('users/(:num)/delete','Users::delete/$1');

$routes->get('purchases',                'Purchases::index');
$routes->get('purchases/new',            'Purchases::new');
$routes->post('purchases',               'Purchases::create');
$routes->get('purchases/(:num)/edit',    'Purchases::edit/$1');
$routes->post('purchases/(:num)',        'Purchases::update/$1');
$routes->post('purchases/(:num)/delete', 'Purchases::delete/$1');
$routes->get('purchases/(:num)',         'Purchases::show/$1');
