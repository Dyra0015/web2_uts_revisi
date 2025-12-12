<?php
class Riwayat {

    public function insert($data){
        global $pdo;

        $stmt = $pdo->prepare("
            INSERT INTO riwayat_transaksi
            (id_transaksi, nama_pembeli, nama_produk, jumlah, total_harga, tanggal_transaksi)
            VALUES (?,?,?,?,?,?)
        ");

        $stmt->execute([
            $data['id_transaksi'],
            $data['nama_pembeli'],
            $data['nama_produk'],
            $data['jumlah'],
            $data['total_harga'],
            $data['tanggal']
        ]);
    }
}
