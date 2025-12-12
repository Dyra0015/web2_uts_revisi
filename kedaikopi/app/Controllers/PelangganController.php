<?php
require_once __DIR__.'/../Models/Pelanggan.php';
class PelangganController{                 //Meminta data kepada Model dengan memanggi items
    public function index(){ $m=new Pelanggan(); $items=$m->all(); include __DIR__.'/../Views/layout/header.php'; include __DIR__.'/../Views/pelanggan_views.php'; include __DIR__.'/../Views/layout/footer.php'; }
    public function create(){ include __DIR__.'/../Views/layout/header.php'; include __DIR__.'/../Views/pelanggan_form.php'; include __DIR__.'/../Views/layout/footer.php'; }
    public function store(){ $m=new Pelanggan(); $m->insert($_POST); header('Location: index.php?p=pelanggan'); }
    public function edit(){ $m=new Pelanggan(); $item=$m->find($_GET['id']); include __DIR__.'/../Views/layout/header.php'; include __DIR__.'/../Views/pelanggan_form.php'; include __DIR__.'/../Views/layout/footer.php'; }
    public function update(){

        $m = new Pelanggan(); //Membuat objek Model Pelanggan
    
        // Simpan data pelanggan lama
        $id_pelanggan = $_POST['id_pelanggan'];
        $nama_baru = $_POST['nama'];
        $notelp_baru = $_POST['notelp'];
    
        // Update data pelanggan
        $m->update([
            'id_pelanggan' => $id_pelanggan,
            'nama' => $nama_baru,
            'notelp' => $notelp_baru
        ]);

        // Update semua transaksi 
        $m->updateTransaksiName($id_pelanggan, $nama_baru);
    
        header('Location: index.php?p=pelanggan');
    }
    
    public function delete(){ $m=new Pelanggan(); 
        require_once __DIR__ . '/../Models/Pelanggan.php';
    $m = new Pelanggan();

    $id = $_GET['id'] ?? null;
    if (!$id) {
        die('ID pelanggan tidak dikirim.');
    }

    $res = $m->delete($id);

    if ($res) {
        header('Location: index.php?p=pelanggan');
        exit;
    } else {
        // Cek apakah pelanggan ada dan kenapa gagal
        $item = $m->find($id);
        if (!$item) {
            die('Pelanggan tidak ditemukan.');
        } else {
            die('Gagal menghapus pelanggan: pelanggan masih punya transaksi atau terjadi error DB.');
        }
    }}
}
