<?php
session_start(); 
require_once __DIR__ . '/config/database.php';
$username_new = 'dyra'; 
$password_new = 'dyra123'; 

try {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
    $stmt->execute([$username_new]);
    $exists = $stmt->fetchColumn();

    if ($exists == 0) {
        $pw = password_hash($password_new, PASSWORD_DEFAULT);
        $stmt_insert = $pdo->prepare('INSERT INTO users(username,password) VALUES(?,?)'); 
        $stmt_insert->execute([$username_new, $pw]);
    }
} catch (Exception $e) {
    
}

require_once __DIR__ . '/app/Controllers/AuthController.php';
require_once __DIR__ . '/app/Controllers/DashboardController.php';
require_once __DIR__ . '/app/Controllers/ProdukController.php';
require_once __DIR__ . '/app/Controllers/PelangganController.php';
require_once __DIR__ . '/app/Controllers/TransaksiController.php';
require_once __DIR__ . '/app/Controllers/RekapController.php';

$path = isset($_GET['p']) ? $_GET['p'] : 'dashboard';

// public routes
$public = ['login','logout'];

if (!isset($_SESSION['user']) && !in_array($path, $public)) {
    $auth = new AuthController();
    $auth->loginForm();
    exit;
}

switch ($path) {
    case 'login': (new AuthController())->login(); break;
    case 'logout': (new AuthController())->logout(); break;
    case 'dashboard': (new DashboardController())->index(); break;

    // produk
    case 'produk': (new ProdukController())->index(); break;
    case 'produk_create': (new ProdukController())->create(); break;
    case 'produk_store': (new ProdukController())->store(); break;
    case 'produk_edit': (new ProdukController())->edit(); break;
    case 'produk_update': (new ProdukController())->update(); break;
    case 'produk_delete': (new ProdukController())->delete(); break;

    // pelanggan
    case 'pelanggan': (new PelangganController())->index(); break;
    case 'pelanggan_create': (new PelangganController())->create(); break;
    case 'pelanggan_store': (new PelangganController())->store(); break;
    case 'pelanggan_edit': (new PelangganController())->edit(); break;
    case 'pelanggan_update': (new PelangganController())->update(); break;
    case 'pelanggan_delete': (new PelangganController())->delete(); break;

    // transaksi
    case 'transaksi': (new TransaksiController())->index(); break;
    case 'transaksi_create': (new TransaksiController())->create(); break;
    case 'transaksi_store': (new TransaksiController())->store(); break;
    case 'transaksi_edit': (new TransaksiController())->edit(); break;
    case 'transaksi_update': (new TransaksiController())->update(); break;
    case 'transaksi_delete': (new TransaksiController())->delete(); break;

    case 'rekap_penjualan': 
        (new RekapController())->index(); //mengarah ke RekapController
        break;

    default:
        echo "404 - Page not found";
}
?>