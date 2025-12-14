<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman Login (Public)
$routes->get('/', 'Login::index');
$routes->get('/login', 'Login::index');
$routes->post('/login', 'Login::attemptLogin');
$routes->get('/logout', 'Login::logout');

// Dashboard Pusat (Redirector)
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);

// --- GRUP ROUTE ADMIN ---
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    
    // Kelola Master Data
    $routes->get('user', 'Admin\UserController::index');
    $routes->get('user/create', 'Admin\UserController::create');
    $routes->post('user/save', 'Admin\UserController::save');
    // ... tambahkan route edit/delete user ...

    $routes->get('fakultas', 'Admin\FakultasController::index');
    $routes->get('jurusan', 'Admin\JurusanController::index');
    $routes->get('prodi', 'Admin\ProdiController::index');
    $routes->get('mahasiswa', 'Admin\MahasiswaController::index');
});

// --- GRUP ROUTE KAPRODI ---
$routes->group('kaprodi', ['filter' => 'kaprodi'], static function ($routes) {
    $routes->get('dashboard', 'Kaprodi\Dashboard::index');
    
    // Kelola Kuisioner
    $routes->get('periode', 'Kaprodi\PeriodeController::index'); // Buat Periode
    $routes->get('pertanyaan', 'Kaprodi\PertanyaanController::index'); // Bank Soal
    $routes->get('laporan', 'Kaprodi\LaporanController::index'); // Lihat Hasil
});

// --- GRUP ROUTE MAHASISWA ---
$routes->group('mahasiswa', ['filter' => 'mahasiswa'], static function ($routes) {
    $routes->get('dashboard', 'Mahasiswa\Dashboard::index');
    
    // Isi Kuisioner
    $routes->get('kuisioner', 'Mahasiswa\KuisionerController::index'); // List Periode
    $routes->get('kuisioner/isi/(:num)', 'Mahasiswa\KuisionerController::isi/$1'); // Form Isi
});

// --- GRUP ROUTE PIMPINAN ---
$routes->group('pimpinan', ['filter' => 'pimpinan'], static function ($routes) {
    $routes->get('dashboard', 'Pimpinan\Dashboard::index');
    $routes->get('laporan', 'Pimpinan\LaporanController::index'); // Lihat Summary
});