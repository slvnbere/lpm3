<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =====================================
// AUTENTIKASI
// =====================================

$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');

$routes->post('login/process', 'Auth::process');
$routes->post('auth/login-admin', 'Auth::process');
$routes->post('auth/login-user', 'Auth::process');

$routes->get('register', 'Auth::register');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/register-user', 'Auth::registerUser');

$routes->get('logout', 'Auth::logout');


// =====================================
// HALAMAN USER / PUBLIK
// =====================================

$routes->get('beranda', 'Home::index');
$routes->get('profil', 'Home::profil');

$routes->get('struktur', 'Home::struktur');
$routes->get('struktur-organisasi', 'Home::struktur');

$routes->get('visi-misi', 'Home::visimisi');

// AKUN USER
$routes->get('akun-saya', 'Akun::index');
$routes->get('akun-saya/riwayat-saran', 'Akun::riwayatSaran');
$routes->get('akun-saya/riwayat-saran/(:num)', 'Akun::detailSaran/$1');



// =====================================
// AKREDITASI
// =====================================

$routes->get('apt', 'Home::apt');
$routes->get('aps-sastra-inggris', 'Home::apsInggris');
$routes->get('aps-sastra-jepang', 'Home::apsJepang');

$routes->get('akreditasi/apt', 'Home::apt');
$routes->get('akreditasi/aps-sastra-inggris', 'Home::apsInggris');
$routes->get('akreditasi/aps-sastra-jepang', 'Home::apsJepang');


// =====================================
// DOKUMEN MUTU / SPMI
// =====================================

// Route SPMI
$routes->get('spmi/penetapan', 'Home::penetapan');
$routes->get('spmi/evaluasi', 'Home::evaluasi');
$routes->get('spmi/pengendalian', 'Home::pengendalian');
$routes->get('spmi/peningkatan', 'Home::peningkatan');

// Route Dokumen Mutu
$routes->get('dokumen-mutu/penetapan', 'Home::penetapan');
$routes->get('dokumen-mutu/evaluasi', 'Home::evaluasi');
$routes->get('dokumen-mutu/pengendalian', 'Home::pengendalian');
$routes->get('dokumen-mutu/peningkatan', 'Home::peningkatan');

// Route pendek untuk link navbar lama
$routes->get('penetapan', 'Home::penetapan');
$routes->get('evaluasi', 'Home::evaluasi');
$routes->get('pengendalian', 'Home::pengendalian');
$routes->get('peningkatan', 'Home::peningkatan');


// =====================================
// DAMPAK TRIDHARMA
// =====================================

$routes->get('dampak/pendidikan', 'Home::dampakPendidikan');
$routes->get('dampak/penelitian', 'Home::dampakPenelitian');
$routes->get('dampak/pkm', 'Home::dampakPkm');

$routes->get('dampak-tridharma/pendidikan', 'Home::dampakPendidikan');
$routes->get('dampak-tridharma/penelitian', 'Home::dampakPenelitian');
$routes->get('dampak-tridharma/pkm', 'Home::dampakPkm');


// =====================================
// INFORMASI PUBLIK
// =====================================

$routes->get('pengumuman', 'Home::pengumuman');
$routes->get('berita', 'Home::berita');


// =====================================
// DOKUMEN PUBLIK
// =====================================

$routes->get('dokumen', 'Home::dokumen');

$routes->get(
    'dokumen/lihat/(:num)',
    'Home::lihatDokumenPublik/$1'
);

$routes->get(
    'dokumen/unduh-publik/(:num)',
    'Home::unduhDokumenPublik/$1'
);

// Kompatibilitas route unduh lama
$routes->get(
    'dokumen/unduh/(:num)',
    'Home::unduhDokumen/$1'
);


// =====================================
// SARAN USER
// =====================================

$routes->post('saran/kirim', 'Saran::kirim');


// =====================================
// HALAMAN ADMIN
// =====================================

$routes->group('admin', ['filter' => 'auth'], function ($routes) {

    // DASHBOARD
    $routes->get('dashboard', 'Admin::index');


    // PROFIL ADMIN
    $routes->get('profil', 'Admin::profil');
    $routes->post('profil/update', 'Admin::updateProfil');


    // KELOLA STAF
    $routes->get('staf', 'Admin::staf');
    $routes->get('staf/tambah', 'Admin::tambahStaf');
    $routes->post('staf/simpan', 'Admin::simpanStaf');
    $routes->get('staf/edit/(:num)', 'Admin::editStaf/$1');
    $routes->post('staf/update/(:num)', 'Admin::updateStaf/$1');
    $routes->post('staf/delete/(:num)', 'Admin::deleteStaf/$1');


    // KELOLA INFORMASI
    $routes->get('informasi', 'InformasiAdmin::index');
    $routes->get('informasi/tambah', 'InformasiAdmin::tambah');
    $routes->post('informasi/simpan', 'InformasiAdmin::simpan');
    $routes->get('informasi/edit/(:num)', 'InformasiAdmin::edit/$1');
    $routes->post('informasi/update/(:num)', 'InformasiAdmin::update/$1');
    $routes->post('informasi/hapus/(:num)', 'InformasiAdmin::hapus/$1');


    // KATEGORI DOKUMEN
    $routes->get('kategori', 'KategoriAdmin::index');
    $routes->get('kategori/edit/(:num)', 'KategoriAdmin::edit/$1');
    $routes->post('kategori/simpan', 'KategoriAdmin::simpan');
    $routes->post('kategori/update/(:num)', 'KategoriAdmin::update/$1');
    $routes->post('kategori/hapus/(:num)', 'KategoriAdmin::hapus/$1');


    // KELOLA DOKUMEN
    $routes->get('dokumen', 'DokumenAdmin::index');
    $routes->get('dokumen/tambah', 'DokumenAdmin::tambah');
    $routes->post('dokumen/simpan', 'DokumenAdmin::simpan');
    $routes->get('dokumen/edit/(:num)', 'DokumenAdmin::edit/$1');
    $routes->post('dokumen/update/(:num)', 'DokumenAdmin::update/$1');
    $routes->post('dokumen/hapus/(:num)', 'DokumenAdmin::hapus/$1');
    $routes->get('dokumen/unduh/(:num)', 'DokumenAdmin::unduh/$1');


    // SARAN MASUK
    $routes->get('saran', 'Admin::saran');
    $routes->get('saran/balas/(:num)', 'Admin::balasSaran/$1');
    $routes->post('saran/balas/(:num)', 'Admin::kirimBalasanSaran/$1');


    // LAPORAN KESELURUHAN WEBSITE
    $routes->get('laporan', 'Admin::laporan');
    $routes->get('laporan/cetak', 'Admin::cetakLaporan');

});