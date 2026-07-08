<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index', ['filter' => 'auth']);

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

$routes->get('produk', 'ProdukController::index', ['filter' => 'auth']);
$routes->get('keranjang', 'KeranjangController::index', ['filter' => 'auth']);
$routes->post('keranjang/tambah', 'KeranjangController::tambah', ['filter' => 'auth']);
$routes->post('keranjang/hapus', 'KeranjangController::hapus', ['filter' => 'auth']);
$routes->get('checkout', 'TransaksiController::form', ['filter' => 'auth']);
$routes->post('checkout', 'TransaksiController::checkout', ['filter' => 'auth']);
$routes->get('checkout/sukses', 'TransaksiController::sukses', ['filter' => 'auth']);
$routes->get('pemasukan', 'PemasukanPengeluaranController::pemasukan', ['filter' => 'auth']);
$routes->get('pengeluaran', 'PemasukanPengeluaranController::pengeluaran', ['filter' => 'auth']);
$routes->get('stok', 'StokBarangController::index', ['filter' => 'auth']);
$routes->get('user', 'UserController::index', ['filter' => 'auth']);
