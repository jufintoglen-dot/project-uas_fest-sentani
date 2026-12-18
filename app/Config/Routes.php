<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ------------------------------------------------------------
// Rute publik (tanpa login): halaman pengunjung festival
// ------------------------------------------------------------
$routes->get('/', 'Publik::index');
$routes->get('agenda', 'Publik::agenda');
$routes->get('agenda/(:num)', 'Publik::detail/$1');
$routes->get('cek-tiket', 'Publik::cekTiket');
$routes->post('cek-tiket', 'Publik::prosesCekTiket');

// Rute login
$routes->get('login', 'Auth::index');
$routes->post('login/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');

// ------------------------------------------------------------
// Rute yang wajib login (semua peran)
// ------------------------------------------------------------
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    // Loket tiket dan check-in: hanya admin dan petugas
    $routes->group('', ['filter' => 'auth:admin|petugas'], static function ($routes) {
        $routes->get('pemesanan', 'Pemesanan::index');
        $routes->get('pemesanan/create', 'Pemesanan::create');
        $routes->post('pemesanan/store', 'Pemesanan::store');
        $routes->get('pemesanan/tiket/(:num)', 'Pemesanan::tiket/$1');

        $routes->get('checkin', 'Checkin::index');
        $routes->post('checkin/proses', 'Checkin::proses');
    });

    // Data master, acara, tiket, dan laporan: hanya admin dan panitia
    $routes->group('', ['filter' => 'auth:admin|panitia'], static function ($routes) {
        // Kategori acara
        $routes->get('kategori', 'Kategori::index');
        $routes->get('kategori/create', 'Kategori::create');
        $routes->post('kategori/store', 'Kategori::store');
        $routes->get('kategori/edit/(:num)', 'Kategori::edit/$1');
        $routes->post('kategori/update/(:num)', 'Kategori::update/$1');
        $routes->post('kategori/delete/(:num)', 'Kategori::delete/$1');

        // Lokasi
        $routes->get('lokasi', 'Lokasi::index');
        $routes->get('lokasi/create', 'Lokasi::create');
        $routes->post('lokasi/store', 'Lokasi::store');
        $routes->get('lokasi/edit/(:num)', 'Lokasi::edit/$1');
        $routes->post('lokasi/update/(:num)', 'Lokasi::update/$1');
        $routes->post('lokasi/delete/(:num)', 'Lokasi::delete/$1');

        // Acara
        $routes->get('acara', 'Acara::index');
        $routes->get('acara/create', 'Acara::create');
        $routes->post('acara/store', 'Acara::store');
        $routes->get('acara/detail/(:num)', 'Acara::detail/$1');
        $routes->get('acara/edit/(:num)', 'Acara::edit/$1');
        $routes->post('acara/update/(:num)', 'Acara::update/$1');
        $routes->post('acara/delete/(:num)', 'Acara::delete/$1');

        // Jenis tiket (per acara)
        $routes->get('tiket/create/(:num)', 'Tiket::create/$1');
        $routes->post('tiket/store/(:num)', 'Tiket::store/$1');
        $routes->get('tiket/edit/(:num)', 'Tiket::edit/$1');
        $routes->post('tiket/update/(:num)', 'Tiket::update/$1');
        $routes->post('tiket/delete/(:num)', 'Tiket::delete/$1');

        // Laporan
        $routes->get('laporan', 'Laporan::index');
        $routes->get('laporan/penjualan', 'Laporan::penjualan');
        $routes->get('laporan/acara', 'Laporan::acara');
    });

    // Pengaturan pengguna: hanya admin
    $routes->group('', ['filter' => 'auth:admin'], static function ($routes) {
        $routes->get('users', 'Users::index');
        $routes->get('users/create', 'Users::create');
        $routes->post('users/store', 'Users::store');
        $routes->get('users/edit/(:num)', 'Users::edit/$1');
        $routes->post('users/update/(:num)', 'Users::update/$1');
        $routes->post('users/delete/(:num)', 'Users::delete/$1');
    });
});
