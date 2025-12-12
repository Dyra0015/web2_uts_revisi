<?php
require_once __DIR__.'/Riwayat.php';

class Transaksi {

    // ambil semua transaksi
    public function __construct()
    {
        global $pdo;       // Ambil koneksi dari database.php
        $this->pdo = $pdo;  // Simpan ke object
    }

    public function all() {
        $sql = "SELECT * FROM transaksi ORDER BY tanggal DESC, id_transaksi DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    // mengambil transaksi dari ID
    public function findByTransaksi($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id_transaksi=?");
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // hapus transaksi + restok
    public function delete($id) {
        global $pdo;

        // restok
        $stmt = $pdo->prepare("SELECT nama_produk, jumlah FROM transaksi WHERE id_transaksi=?");
        $stmt->execute([$id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $r) {
            $restore = $pdo->prepare("
                UPDATE produk SET stok = stok + ? WHERE kode_produk = ?
            ");
            $restore->execute([$r['jumlah'], $r['nama_produk']]);
        }

        // hapus transaksi
        $stmt = $pdo->prepare("DELETE FROM transaksi WHERE id_transaksi=?");
        $stmt->execute([$id]);
    }

    // ID Transaksi
    private function randomString($length = 6) {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $result = '';
        for ($i = 0; $i < $length; $i++) {
            $result .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $result;
    }

    public function generateId() {
        return "TR-" . $this->randomString(6);
    }

    public function insert($data, $isEdit = false) {
        global $pdo;

        // Ambil harga produk
        $stmt = $pdo->prepare("SELECT harga FROM produk WHERE kode_produk=?");
        $stmt->execute([$data['nama_produk']]);
        $harga = $stmt->fetchColumn();

        $total = $harga * $data['jumlah'];

        // simpan transaksi
        $stmt = $pdo->prepare("
            INSERT INTO transaksi (id_transaksi, nama_pembeli, nama_produk, jumlah, total_harga, tanggal)
            VALUES (?,?,?,?,?,?)
        ");
        $stmt->execute([
            $data['id_transaksi'],
            $data['nama_pembeli'],
            $data['nama_produk'],
            $data['jumlah'],
            $total,
            $data['tanggal']
        ]);

        // kurangi stok
        $update = $pdo->prepare("UPDATE produk SET stok = stok - ? WHERE kode_produk=?");
        $update->execute([$data['jumlah'], $data['nama_produk']]);

        // auto masuk ke riwayat
        $r = new Riwayat();
        $r->insert([
            'id_transaksi' => $data['id_transaksi'],
            'nama_pembeli' => $data['nama_pembeli'],
            'nama_produk' => $data['nama_produk'],
            'jumlah' => $data['jumlah'],
            'total_harga' => $total,
            'tanggal' => $data['tanggal']
        ]);
    }
}
