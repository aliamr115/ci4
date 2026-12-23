<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index');
$routes->get('/beranda', 'Home::beranda');
//$routes->get('/mahasiswa', 'Home::mahasiswa');
$routes->get('mahasiswa', 'Mahasiswa::index');
$routes->get('dosen', 'Dosen::index');
$routes->get('matakuliah', 'MataKuliah::index');
$routes->get('/tentang', 'Home::tentang');

//MAHASISWA
$routes->group('mahasiswa', ['filter' => 'auth'], function($routes) {

    $routes->get('/', 'Mahasiswa::index');

    $routes->get('create', 'Mahasiswa::create');

    $routes->post('store', 'Mahasiswa::store');

    $routes->get('edit/(:num)', 'Mahasiswa::edit/$1');

    $routes->post('update/(:num)', 'Mahasiswa::update/$1');

    $routes->post('delete/(:num)', 'Mahasiswa::delete/$1');

});


//DOSEN
// Menampilkan seluruh dosen
$routes->get('dosen', 'Dosen::index');

// Menampilkan formulir tambah
$routes->get('dosen/create', 'Dosen::create');

// Menyimpan data baru
$routes->post('dosen/store', 'Dosen::store');

// Menampilkan formulir edit
$routes->get('dosen/edit/(:num)', 'Dosen::edit/$1');

// Memproses perubahan data
$routes->post('dosen/update/(:num)', 'Dosen::update/$1');

// Menghapus data
$routes->post('dosen/delete/(:num)', 'Dosen::delete/$1');

//MATAKULIAH
// Menampilkan seluruh matakuliah
$routes->get('matakuliah', 'MataKuliah::index');

// Menampilkan formulir tambah
$routes->get('matakuliah/create', 'MataKuliah::create');

// Menyimpan data baru
$routes->post('matakuliah/store', 'MataKuliah::store');

// Menampilkan formulir edit
$routes->get('matakuliah/edit/(:num)', 'MataKuliah::edit/$1');

// Memproses perubahan data
$routes->post('matakuliah/update/(:num)', 'MataKuliah::update/$1');

// Menghapus data
$routes->post('matakuliah/delete/(:num)', 'MataKuliah::delete/$1');

$routes->get('/login', 'Auth::login');
$routes->post('/proses-login', 'Auth::prosesLogin');
$routes->get('/logout', 'Auth::logout');
