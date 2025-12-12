<?php
if(!isset($_SESSION)) session_start();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kedai Kopi - Kasir</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{background:#f7f3ef;}
    .brand{font-family:Georgia,serif; font-weight:700;}
    .card-cafe{border-radius:1rem; box-shadow:0 6px 18px rgba(0,0,0,0.08)}
    .nav-link.active{font-weight:600}
</style>
</head>
<body>
<?php if (isset($_SESSION['user'])): //  Navbar ?>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#3e2723">
        <div class="container">
            <a class="navbar-brand brand" href="index.php">Kedai Kopi</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?p=produk">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?p=transaksi">Transaksi</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?p=pelanggan">Pelanggan</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?p=rekap_penjualan">Rekap Penjualan</a></li>
                </ul>
            <div class="d-flex">
            <?php if(isset($_SESSION['user'])): ?>
            <span class="text-light me-3">Hi, <?=htmlspecialchars($_SESSION['user']['username'])?></span>
            <a class="btn btn-outline-light" href="index.php?p=logout">Logout</a>
            <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<div class="container py-4">
<?php endif; // akhir Navbar dan Container ?>