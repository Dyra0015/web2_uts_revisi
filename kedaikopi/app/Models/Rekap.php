<?php
require_once 'config/database.php';

class Rekap {
    private $pdo;

    public function __construct() {
        // Menggunakan static method Database::connect()
        $this->pdo = Database::connect();
    }

    public function getRekapBulanan($tahun) {
        $sql = "
            SELECT 
                DATE_FORMAT(th.tanggal, '%Y-%m') AS bulan_tahun,
                SUM(th.total_keseluruhan) AS total_penjualan,
                COUNT(th.id_transaksi) AS total_transaksi,
                SUM(td.jumlah) AS total_item_terjual
            FROM 
                transaksi_header th
            JOIN 
                transaksi_detail td ON th.id_transaksi = td.id_transaksi
            WHERE 
                YEAR(th.tanggal) = :tahun
            GROUP BY 
                bulan_tahun
            ORDER BY 
                bulan_tahun ASC
        ";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':tahun', $tahun, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>