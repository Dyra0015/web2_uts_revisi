<?php
class RekapController{
    public function index(){
        global $pdo;

        // Ambil parameter filter tanggal dari URL
        $tanggalMulai = isset($_GET['tanggal_mulai']) ? $_GET['tanggal_mulai'] : date('Y-m-01');
        $tanggalAkhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : date('Y-m-d');

        // Query untuk mengambil data penjualan per tanggal
        $stmt = $pdo->prepare("
            SELECT
                DATE(tanggal) as Tanggal,
                DATE_FORMAT(tanggal, '%d %b %Y') as TanggalFormat,
                SUM(total_harga) as Penjualan,
                COUNT(id_transaksi) as Transaksi,
                SUM(jumlah) as Item
            FROM transaksi
            WHERE DATE(tanggal) >= :tanggal_mulai AND DATE(tanggal) <= :tanggal_akhir
            GROUP BY DATE(tanggal)
            ORDER BY DATE(tanggal) DESC
        ");
        
        $stmt->execute([
            ':tanggal_mulai' => $tanggalMulai,
            ':tanggal_akhir' => $tanggalAkhir
        ]);
        
        $dailySales = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Debug: cek apakah ada data
        // echo "<pre>Tanggal Mulai: $tanggalMulai | Tanggal Akhir: $tanggalAkhir</pre>";
        // echo "<pre>"; print_r($dailySales); echo "</pre>";

        // Hitung total keseluruhan untuk periode yang dipilih
        $stmtTotal = $pdo->prepare("
            SELECT
                SUM(total_harga) as TotalPenjualan,
                COUNT(id_transaksi) as TotalTransaksi,
                SUM(jumlah) as TotalItem
            FROM transaksi
            WHERE DATE(tanggal) >= :tanggal_mulai AND DATE(tanggal) <= :tanggal_akhir
        ");
        
        $stmtTotal->execute([
            ':tanggal_mulai' => $tanggalMulai,
            ':tanggal_akhir' => $tanggalAkhir
        ]);
        
        $totalData = $stmtTotal->fetch(PDO::FETCH_ASSOC);

        include __DIR__.'/../Views/layout/header.php';
        include __DIR__.'/../Views/rekap_views.php';
        include __DIR__.'/../Views/layout/footer.php';
    }
}
?>