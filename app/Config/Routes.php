<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 1. Rute Halaman Utama (Langsung buka daftar peserta)
$routes->get('/', 'Peserta::index'); 

// 2. Rute Manajemen Peserta
$routes->get('peserta', 'Peserta::index');           // Tampilan Utama
$routes->get('peserta/edit/(:num)', 'Peserta::edit/$1');   // Form Edit (Baru ditambahkan)
$routes->get('peserta/delete/(:num)', 'Peserta::delete/$1'); // Proses Hapus
$routes->post('peserta/save', 'Peserta::save');       // Proses Simpan/Update

// 3. Rute AJAX (Untuk Dropdown Kabupaten)
$routes->post('peserta/getKabupaten', 'Peserta::getKabupaten');

// Tambahkan baris ini di Routes.php
$routes->get('peserta/deleteFoto/(:num)', 'Peserta::deleteFoto/$1');