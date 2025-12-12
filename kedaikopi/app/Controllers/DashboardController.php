<?php
class DashboardController{
    public function index(){
        global $pdo;

        $sold = $pdo->query('SELECT SUM(jumlah) as sold FROM transaksi')->fetch(PDO::FETCH_ASSOC)['sold'] ?? 0;
        $produkCount = $pdo->query('SELECT COUNT(*) as c FROM produk')->fetch(PDO::FETCH_ASSOC)['c'];
        $pelangganCount = $pdo->query('SELECT COUNT(*) as c FROM pelanggan')->fetch(PDO::FETCH_ASSOC)['c'];
        $transaksiCount = $pdo->query('SELECT COUNT(*) as c FROM transaksi')->fetch(PDO::FETCH_ASSOC)['c'];

        // Query untuk Best Seller (Top 5 produk terlaris)
        // JOIN transaksi.nama_produk dengan produk.kode_produk
        try {
            $stmtBestSeller = $pdo->query("
                SELECT 
                    p.nama_produk as nama_produk,
                    SUM(t.jumlah) as total_terjual,
                    SUM(t.total_harga) as total_pendapatan
                FROM transaksi t
                JOIN produk p ON t.nama_produk = p.kode_produk
                GROUP BY p.kode_produk, p.nama_produk
                ORDER BY total_terjual DESC
                LIMIT 5
            ");
            $bestSellers = $stmtBestSeller->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $bestSellers = [];
        }

        include __DIR__.'/../Views/layout/header.php';
        include __DIR__.'/../Views/dashboard.php';
        include __DIR__.'/../Views/layout/footer.php';
    }
}
?>