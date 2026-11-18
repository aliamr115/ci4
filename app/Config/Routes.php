<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index');

$routes->get('/beranda', 'Home::beranda');

$routes->get('/mahasiswa', 'Home::mahasiswa');

$routes->get('/dosen', 'Home::dosen');

$routes->get('/matakuliah', 'Home::matakuliah');

$routes->get('/tentang', 'Home::tentang');
