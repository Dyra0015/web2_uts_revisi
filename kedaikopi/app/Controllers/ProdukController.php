<!--menghubungkan models dan views-->
<?php
require_once __DIR__.'/../Models/Produk.php';
class ProdukController{
    //tampilan daftar produk
    public function index(){
        $m = new Produk();
    
        // ambil kategori dari URL kalau ada
        $kategori = $_GET['kategori'] ?? 'Semua';
    
        // jika kategori = Semua maka ambil semua data
        if($kategori == 'Semua'){
            $items = $m->all();
        } else {
            $items = $m->filterByKategori($kategori);
        }
    
        $totalStok = $m->totalStok();
        $kategoriList = ["Semua", "Coffee Based (Kopi)", "Non-Coffee", "Teh"];
    
        include __DIR__.'/../Views/layout/header.php';
        include __DIR__.'/../Views/produk_views.php';
        include __DIR__.'/../Views/layout/footer.php';
    }
    
    //Menampilkan form tambah produk
    public function create(){
        $m = new Produk();                          // ← tambah
        $kodeOtomatis = $m->generateKode();        // ← tambah

        $kategoriList = ["Coffee Based (Kopi)", "Non-Coffee", "Teh"];
        include __DIR__.'/../Views/layout/header.php';
        include __DIR__.'/../Views/produk_form.php';
        include __DIR__.'/../Views/layout/footer.php';
    }


    //proses tombol Simpan pada saat TAMBAH
    public function store(){
        $m = new Produk();
        $m->insert($_POST);
        header('Location: index.php?p=produk');
    }
     //membuka halaman form EDIT produk
     public function edit(){
        $m = new Produk();
        $item = $m->find($_GET['no']);
        $kategoriList = ["Coffee Based (Kopi)", "Non-Coffee", "Teh"];
        include __DIR__.'/../Views/layout/header.php';
        include __DIR__.'/../Views/produk_form.php';
        include __DIR__.'/../Views/layout/footer.php';
    }
     //proses tombol Simpan pada saat EDIT
    public function update(){
        $m = new Produk();
        $m->update($_POST);
        header('Location: index.php?p=produk');
    }
    public function delete(){
        $m = new Produk();
        $m->delete($_GET['no']);
        header('Location: index.php?p=produk');
    }
}
