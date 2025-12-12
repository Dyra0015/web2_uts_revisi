<?php
require_once __DIR__.'/../Models/Transaksi.php';
require_once __DIR__.'/../Models/Produk.php';
require_once __DIR__.'/../Models/Pelanggan.php';

class TransaksiController {

    // menampilkan daftar transaksi
    public function index() {
        $m = new Transaksi();
        $rawItems = $m->all();

        $groupedItems = [];
        foreach ($rawItems as $row) {
            $id = $row['id_transaksi'];
            if (!isset($groupedItems[$id])) {
                $groupedItems[$id] = [
                    'id_transaksi' => $id,
                    'nama_pembeli' => $row['nama_pembeli'],
                    'total_transaksi' => 0,
                    'tanggal' => $row['tanggal'],
                    'items' => []
                ];
            }
            $groupedItems[$id]['total_transaksi'] += (float)$row['total_harga'];
            $groupedItems[$id]['items'][] = [
                'nama_produk' => $row['nama_produk'],
                'jumlah' => $row['jumlah'],
                'total_harga' => $row['total_harga']
            ];
        }
        $items = $groupedItems;

        include __DIR__.'/../Views/layout/header.php'; 
        include __DIR__.'/../Views/transaksi_views.php'; 
        include __DIR__.'/../Views/layout/footer.php'; 
    }

    // Form untuk tambah transaksi
    public function create() {
        $p = new Produk();
        $products = $p->allInStock();   // hanya produk stok > 0

        include __DIR__.'/../Views/layout/header.php'; 
        include __DIR__.'/../Views/transaksi_form.php'; 
        include __DIR__.'/../Views/layout/footer.php'; 
    }


    // Simpan transaksi (tambah & edit)
    public function store($isEdit = false) {
        $m = new Transaksi();
        $pm = new Pelanggan();

        $data = $_POST;

        // jika edit 
        if ($isEdit) {
            $id_transaksi = $data['id_transaksi_old'];
            $m->delete($id_transaksi); // hapus item lama

            // Update nama pelanggan lama jika berubah
            if (!empty($data['notelp'])) {
                $pm->updateName($data['nama_pembeli_old'], $data['nama_pembeli'], $data['notelp']);
            } else {
                // Update nama saja, tidak mengubah nomor telepon
                $pm->updateName($data['nama_pembeli_old'], $data['nama_pembeli'], null, false);
            }

        } 
        // jika tambah data
        else {
            $id_transaksi = $m->generateId();
            // Simpan pelanggan baru atau update jika sudah ada
            $pm->saveOrUpdate($data['nama_pembeli'], $data['notelp'] ?? null);
        }

        // Simpan semua item produk transaksi
        foreach ($data['nama_produk'] as $i => $kode) {
            if (empty($kode)) continue;

            $m->insert([
                'id_transaksi' => $id_transaksi,
                'nama_pembeli' => $data['nama_pembeli'],
                'nama_produk'  => $kode,
                'jumlah'       => $data['jumlah'][$i],
                'tanggal'      => $data['tanggal']
            ]);
        }

        header("Location: index.php?p=transaksi");
        exit;
    }

    // Method untuk edit transaksi
    public function edit() {
        $m = new Transaksi();
        $id = $_GET['no'];

        $items = $m->findByTransaksi($id);
        if (!$items) die("Transaksi tidak ditemukan.");

        $p = new Produk();
        // sebelumnya: $products = $p->all();
        $products = $p->allInStock();

        $nama_lama = $items[0]['nama_pembeli'];

        include __DIR__.'/../Views/layout/header.php';
        include __DIR__.'/../Views/transaksi_form.php';
        include __DIR__.'/../Views/layout/footer.php';
    }


    // Method untuk update transaksi (dipanggil di index.php)
    public function update() {
        $this->store(true);
    }

    // Hapus transaksi
    public function delete() {
        $m = new Transaksi();
        $m->delete($_GET['no']);
        header("Location: index.php?p=transaksi");
    }

}
