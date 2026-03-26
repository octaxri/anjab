<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public routes (no authentication required)
$routes->get('/', 'Auth::login');
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/processLogin', 'Auth::processLogin');

// Protected routes (authentication required)
$routes->group('', ['filter' => 'auth'], function($routes) {
    
    // Dashboard
    $routes->get('dashboard', 'Dashboard::index');
    
    // Logout
    $routes->get('auth/logout', 'Auth::logout');
    $routes->get('auth/change-password', 'Auth::changePassword');
    $routes->post('auth/processChangePassword', 'Auth::processChangePassword');
    
    // Perangkat Daerah (Admin only - role level 1)
    $routes->group('perangkat-daerah', ['filter' => 'role:1'], function($routes) {
        $routes->get('/', 'PerangkatDaerah::index');
        $routes->get('create', 'PerangkatDaerah::create');
        $routes->post('store', 'PerangkatDaerah::store');
        $routes->get('edit/(:num)', 'PerangkatDaerah::edit/$1');
        $routes->post('update/(:num)', 'PerangkatDaerah::update/$1');
        $routes->get('delete/(:num)', 'PerangkatDaerah::delete/$1');
    });
    
    // Unit Kerja
    $routes->group('unit-kerja', ['filter' => 'role:1,2'], function($routes) {
        $routes->get('/', 'UnitKerja::index');
        $routes->get('create', 'UnitKerja::create');
        $routes->post('store', 'UnitKerja::store');
        $routes->get('edit/(:num)', 'UnitKerja::edit/$1');
        $routes->post('update/(:num)', 'UnitKerja::update/$1');
        $routes->get('delete/(:num)', 'UnitKerja::delete/$1');
    });
    
    // Jabatan
    $routes->group('jabatan', ['filter' => 'role:1,2'], function($routes) {
        $routes->get('/', 'Jabatan::index');
        $routes->get('create', 'Jabatan::create');
        $routes->post('store', 'Jabatan::store');
        $routes->get('detail/(:num)', 'Jabatan::detail/$1');
        $routes->get('edit/(:num)', 'Jabatan::edit/$1');
        $routes->post('update/(:num)', 'Jabatan::update/$1');
        $routes->get('delete/(:num)', 'Jabatan::delete/$1');
        $routes->get('approve/(:num)', 'Jabatan::approve/$1');
    });
    
    // Pegawai
    $routes->group('pegawai', ['filter' => 'role:1,2'], function($routes) {
        $routes->get('/', 'Pegawai::index');
        $routes->get('create', 'Pegawai::create');
        $routes->post('store', 'Pegawai::store');
        $routes->get('detail/(:num)', 'Pegawai::detail/$1');
        $routes->get('edit/(:num)', 'Pegawai::edit/$1');
        $routes->post('update/(:num)', 'Pegawai::update/$1');
        $routes->get('delete/(:num)', 'Pegawai::delete/$1');
    });
    
    // Anjab (Analisis Jabatan)
    $routes->group('anjab', ['filter' => 'role:1,2'], function($routes) {
        $routes->get('/', 'Anjab::index');
        $routes->get('create', 'Anjab::create');
        $routes->post('store', 'Anjab::store');
        $routes->get('detail/(:num)', 'Anjab::detail/$1');
        $routes->get('edit/(:num)', 'Anjab::edit/$1');
        $routes->post('update/(:num)', 'Anjab::update/$1');
        $routes->get('submit/(:num)', 'Anjab::submit/$1');
    });
    
    // ABK (Analisis Beban Kerja)
    $routes->group('abk', ['filter' => 'role:1,2'], function($routes) {
        $routes->get('/', 'Abk::index');
        $routes->get('create', 'Abk::create');
        $routes->post('store', 'Abk::store');
        $routes->get('detail/(:num)', 'Abk::detail/$1');
        $routes->get('edit/(:num)', 'Abk::edit/$1');
        $routes->post('update/(:num)', 'Abk::update/$1');
        $routes->get('calculate/(:num)', 'Abk::calculate/$1');
        $routes->get('peta-jabatan', 'Abk::petaJabatan');
    });
    
    // Evjab Struktural
    $routes->group('evjab/struktural', ['filter' => 'role:1,2'], function($routes) {
        $routes->get('/', 'EvjabStruktural::index');
        $routes->get('create', 'EvjabStruktural::create');
        $routes->post('store', 'EvjabStruktural::store');
        $routes->get('detail/(:num)', 'EvjabStruktural::detail/$1');
        $routes->get('edit/(:num)', 'EvjabStruktural::edit/$1');
        $routes->post('update/(:num)', 'EvjabStruktural::update/$1');
        $routes->get('calculate/(:num)', 'EvjabStruktural::calculate/$1');
    });
    
    // Evjab Fungsional
    $routes->group('evjab/fungsional', ['filter' => 'role:1,2'], function($routes) {
        $routes->get('/', 'EvjabFungsional::index');
        $routes->get('create', 'EvjabFungsional::create');
        $routes->post('store', 'EvjabFungsional::store');
        $routes->get('detail/(:num)', 'EvjabFungsional::detail/$1');
        $routes->get('edit/(:num)', 'EvjabFungsional::edit/$1');
        $routes->post('update/(:num)', 'EvjabFungsional::update/$1');
        $routes->get('calculate/(:num)', 'EvjabFungsional::calculate/$1');
    });
    
    // Validasi (Role level 3 only)
    $routes->group('validasi', ['filter' => 'role:3'], function($routes) {
        $routes->get('/', 'Validasi::index');
        $routes->get('anjab', 'Validasi::anjab');
        $routes->get('abk', 'Validasi::abk');
        $routes->get('approve-anjab/(:num)', 'Validasi::approveAnjab/$1');
        $routes->get('reject-anjab/(:num)', 'Validasi::rejectAnjab/$1');
        $routes->get('approve-abk/(:num)', 'Validasi::approveAbk/$1');
        $routes->get('reject-abk/(:num)', 'Validasi::rejectAbk/$1');
    });
    
    // Laporan
    $routes->group('laporan', ['filter' => 'role:1,2,3'], function($routes) {
        $routes->get('/', 'Laporan::index');
        $routes->get('anjab/(:num)', 'Laporan::anjab/$1');
        $routes->get('abk/(:num)', 'Laporan::abk/$1');
        $routes->get('evjab-struktural/(:num)', 'Laporan::evjabStruktural/$1');
        $routes->get('evjab-fungsional/(:num)', 'Laporan::evjabFungsional/$1');
        $routes->get('peta-jabatan', 'Laporan::petaJabatan');
        $routes->get('berita-acara/(:num)', 'Laporan::beritaAcara/$1');
        $routes->get('export-pdf/(:any)/(:num)', 'Laporan::exportPdf/$1/$2');
        $routes->get('export-xls/(:any)/(:num)', 'Laporan::exportXls/$1/$2');
        $routes->get('export-doc/(:any)/(:num)', 'Laporan::exportDoc/$1/$2');
    });
    
    // Pengaturan (Admin only - role level 1)
    $routes->group('pengaturan', ['filter' => 'role:1'], function($routes) {
        $routes->get('/', 'Pengaturan::index');
        $routes->post('save', 'Pengaturan::save');
        $routes->get('backup-db', 'Pengaturan::backupDatabase');
    });
    
    // User Management (Admin only - role level 1)
    $routes->group('users', ['filter' => 'role:1'], function($routes) {
        $routes->get('/', 'Users::index');
        $routes->get('create', 'Users::create');
        $routes->post('store', 'Users::store');
        $routes->get('edit/(:num)', 'Users::edit/$1');
        $routes->post('update/(:num)', 'Users::update/$1');
        $routes->get('delete/(:num)', 'Users::delete/$1');
        $routes->get('reset-password/(:num)', 'Users::resetPassword/$1');
    });
});
