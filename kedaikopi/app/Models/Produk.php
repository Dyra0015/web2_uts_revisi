<?php
class Produk {

    protected $pdo;

    public function __construct() {
        global $pdo; 
        $this->pdo = $pdo; 
    }

    protected $table = 'produk';

    // TAMPIL SEMUA PRODUK
    public function all() {
        $stmt = $this->pdo->query("
            SELECT * FROM produk 
            ORDER BY CAST(SUBSTRING(kode_produk, 2) AS UNSIGNED) ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // TAMPIL HANYA PRODUK YANG STOK > 0
    public function allInStock() {
        $stmt = $this->pdo->query("
            SELECT * FROM {$this->table}
            WHERE stok > 0
            ORDER BY CAST(SUBSTRING(kode_produk, 2) AS UNSIGNED) ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // CARI PRODUK BERDASARKAN KODE
    public function find($kode_produk) {
        $stmt = $this->pdo->prepare("SELECT * FROM produk WHERE kode_produk = ?");
        $stmt->execute([$kode_produk]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data) {

        // ➤ VALIDASI dipanggil di sini
        $this->validate($data);
    
        // kalau dari form sudah ada kode_produk, pakai itu
        // kalau tidak ada (jaga-jaga), baru generate
        $kodeBaru = !empty($data['kode_produk']) 
            ? $data['kode_produk'] 
            : $this->generateKode();
    
        $stmt = $this->pdo->prepare("
            INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok) 
            VALUES (?, ?, ?, ?, ?)
        ");
    
        $stmt->execute([
            $kodeBaru,
            $data['nama'],
            $data['kategori'],
            $data['harga'],
            $data['stok']
        ]);
    }
    

    // UPDATE PRODUK
    public function update($data) {

        // ➤ VALIDASI dipanggil di sini
        $this->validate($data);

        $stmt = $this->pdo->prepare("
            UPDATE produk 
            SET nama_produk=?, kategori=?, harga=?, stok=?
            WHERE kode_produk=?
        ");

        $stmt->execute([
            $data['nama'],
            $data['kategori'],
            $data['harga'],
            $data['stok'],
            $data['kode_produk']
        ]);
    }

    // ➤ FUNGSI VALIDASI (HARGA & STOK TIDAK BOLEH MINUS)
    private function validate($data) {

        $errors = [];

        // harga harus lebih dari 0
        if (!isset($data['harga']) || $data['harga'] <= 0) {
            $errors[] = "Harga harus lebih dari 0!";
        }


        if ($data['stok'] < 0) {
            $errors[] = "Stok tidak boleh negatif!";
        }

        if (!empty($errors)) {

            // simpan pesan error ke session
            $_SESSION['error'] = implode("<br>", $errors);

            // redirect balik ke form tambah atau edit
            if (isset($data['kode_produk'])) {
                // kalau edit
                header("Location: index.php?p=produk_edit&no=" . $data['kode_produk']);
            } else {
                // kalau tambah
                header("Location: index.php?p=produk_create");
            }

            exit;
        }
    }

    // HAPUS PRODUK
    public function delete($kode_produk) {
        $stmt = $this->pdo->prepare("DELETE FROM produk WHERE kode_produk=?");
        $stmt->execute([$kode_produk]);
    }

    public function generateKode()
{
    $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $numbers = '0123456789';

    $maxTry = 50;
    $attempt = 0;

    do {
        $attempt++;

        // 3 karakter acak
        $kodeRandom = '';
        for ($i = 0; $i < 3; $i++) {
            if (random_int(0, 1) === 1) {
                $kodeRandom .= $letters[random_int(0, 25)];
            } else {
                $kodeRandom .= $numbers[random_int(0, 9)];
            }
        }

        // gabungkan dengan prefix
        $kodeBaru = "PR-" . $kodeRandom;

        // cek apakah kode sudah ada di database
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->table} WHERE kode_produk = ?");
        $stmt->execute([$kodeBaru]);
        $count = (int) $stmt->fetchColumn();

        if ($count === 0) {
            return $kodeBaru; // kode unik, aman
        }

    } while ($attempt < $maxTry);

    throw new Exception("Gagal membuat kode unik setelah {$maxTry} percobaan.");
}

    public function filterByKategori($kategori){
        $sql = "SELECT * FROM produk WHERE kategori = :kat";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':kat', $kategori);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function totalStok() {
        $stmt = $this->pdo->query("SELECT SUM(stok) AS total FROM produk");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
}
