<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Route bebas akses (BELUM login boleh masuk)
$routes->get('login', 'AuthController::login');
$routes->post('authenticate', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

// Route yang WAJIB login (dilindungi AuthFilter)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // Mahasiswa
    $routes->get('/', 'MahasiswaController::index');
    $routes->get('mahasiswa', 'MahasiswaController::index');
    $routes->get('mahasiswa/tambah', 'MahasiswaController::create');
    $routes->post('mahasiswa/store', 'MahasiswaController::store');
    $routes->get('mahasiswa/edit/(:segment)', 'MahasiswaController::edit/$1');
    $routes->post('mahasiswa/update', 'MahasiswaController::update');
    $routes->post('mahasiswa/delete', 'MahasiswaController::delete');

    // Mata Kuliah
    $routes->get('matakuliah', 'MataKuliahController::index');
    $routes->get('matakuliah/tambah', 'MataKuliahController::create');
    $routes->post('matakuliah/store', 'MataKuliahController::store');
    $routes->get('matakuliah/edit/(:segment)', 'MataKuliahController::edit/$1');
    $routes->post('matakuliah/update', 'MataKuliahController::update');
    $routes->post('matakuliah/delete', 'MataKuliahController::delete');

    // Absensi
    $routes->get('absensi', 'AbsensiController::index');
    $routes->post('absensi/update', 'AbsensiController::update');
    $routes->post('absensi/delete', 'AbsensiController::delete');
});