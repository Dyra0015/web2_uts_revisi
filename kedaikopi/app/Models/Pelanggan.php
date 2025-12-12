<?php
class Pelanggan {
    // Ambil semua data
    public function all() { 
        global $pdo;
        return $pdo->query("SELECT * FROM pelanggan ORDER BY id_pelanggan ASC")->fetchAll(PDO::FETCH_ASSOC);
    }// all() memanggil data

    // Tambah data baru
    public function insert($data) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO pelanggan (nama_pelanggan, no_telp) VALUES (?, ?)");
        $stmt->execute([$data['nama'], $data['notelp'] ?: null]);
        return $pdo->lastInsertId();
    }

    // Update data pelanggan
public function update($data) {
    global $pdo;

    $stmt = $pdo->prepare("
        UPDATE pelanggan
        SET nama_pelanggan = ?, no_telp = ?
        WHERE id_pelanggan = ?
    ");

    $notelp = trim($data['notelp'] ?? '');
    $notelp = ($notelp === '') ? null : $notelp;

    return $stmt->execute([
        trim($data['nama']),
        $notelp,
        $data['id_pelanggan']
    ]);
}

    // Hapus pelanggan berdasarkan ID jika tidak punya transaksi
    public function delete($id) {
        global $pdo;

        // Ambil nama pelanggan dulu
        $stmt = $pdo->prepare("SELECT nama_pelanggan FROM pelanggan WHERE id_pelanggan = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            // Tidak ditemukan
            return false;
        }

        $nama = $row['nama_pelanggan'];

        // Cek apakah pelanggan punya transaksi
        $cek = $pdo->prepare("SELECT COUNT(*) as total FROM transaksi WHERE nama_pembeli = ?");
        $cek->execute([$nama]);
        $total = (int) $cek->fetchColumn();

        if ($total > 0) {
            // Masih punya transaksi -> tidak dihapus
            return false;
        }

        // Hapus pelanggan
        $del = $pdo->prepare("DELETE FROM pelanggan WHERE id_pelanggan = ?");
        return $del->execute([$id]);
    }

    // Simpan atau update pelanggan berdasarkan nama
    public function saveOrUpdate($nama, $notelp) {
        global $pdo;

        $nama = trim($nama);
        $notelp = trim($notelp ?? '');

        $stmt = $pdo->prepare("SELECT * FROM pelanggan WHERE nama_pelanggan = ?");
        $stmt->execute([$nama]);
        $cek = $stmt->fetch(PDO::FETCH_ASSOC);

        // Jika variabel $cek ada isinya (artinya, nama pelanggan SUDAH ditemukan di database)
        if ($cek) {
            $this->update([
                'id_pelanggan' => $cek['id_pelanggan'],
                'nama' => $nama,
                'notelp' => $notelp
            ]);
            // Perintah: Panggil method 'update' untuk memperbarui data pelanggan lama.
            return $cek['id_pelanggan']; // Pengembalian: Kembalikan ID pelanggan yang sudah ada (tidak perlu ID baru).

        // Jika variabel $cek kosong (artinya, nama pelanggan TIDAK ditemukan di database)
        } else {
            return $this->insert([
                'nama' => $nama,
                'notelp' => $notelp
            ]);
            // Perintah: Panggil method 'insert' untuk membuat data pelanggan baru.
            // Pengembalian: Kembalikan ID pelanggan baru yang baru saja dibuat.
        }
    }
}
