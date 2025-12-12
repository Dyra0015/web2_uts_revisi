<div class="row g-3">
    <div class="col-md-8">
        <div class="card p-3 card-cafe">
            <h5>Ringkasan Penjualan</h5>
            <div class="row">
                <div class="col-sm-4"><div class="p-3 bg-white rounded">Produk terdaftar: <strong><?=$produkCount?></strong></div></div>
                <div class="col-sm-4"><div class="p-3 bg-white rounded">Total pelanggan: <strong><?=$pelangganCount?></strong></div></div>
                <div class="col-sm-4"><div class="p-3 bg-white rounded">Transaksi: <strong><?=$transaksiCount?></strong></div></div>
            </div>
            <div class="mt-3">Total item terjual: <strong><?=($sold?:0)?></strong></div>
        </div>

        <!-- Best Seller Section -->
        <div class="card p-3 card-cafe mt-3">
            <h5 class="mb-3">🏆 Best Seller</h5>
            <?php if (!empty($bestSellers)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Rank</th>
                                <th>Produk</th>
                                <th>Terjual</th>
                                <th>Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bestSellers as $index => $item): ?>
                                <tr>
                                    <td>
                                        <?php if ($index === 0): ?>
                                            <span class="badge" style="background-color:#ffc107; color:#000; padding:4px 12px; border-radius:12px;">🥇 1</span>
                                        <?php elseif ($index === 1): ?>
                                            <span class="badge" style="background-color:#c0c0c0; color:#000; padding:4px 12px; border-radius:12px;">🥈 2</span>
                                        <?php elseif ($index === 2): ?>
                                            <span class="badge" style="background-color:#cd7f32; color:#fff; padding:4px 12px; border-radius:12px;">🥉 3</span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-dark" style="padding:4px 12px; border-radius:12px;"><?=$index + 1?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?=htmlspecialchars($item['nama_produk'])?></strong></td>
                                    <td><?=$item['total_terjual']?></td>
                                    <td>Rp <?=number_format($item['total_pendapatan'], 0, ',', '.')?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted text-center">Belum ada data penjualan</p>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card p-3 card-cafe">
            <h5>Quick Actions</h5>
            <a class="btn btn-outline-dark mb-2 w-100" href="index.php?p=transaksi_create">Buat Transaksi</a>
            <a class="btn btn-outline-dark mb-2 w-100" href="index.php?p=produk_create">Tambah Produk</a>
        </div>
    </div>
</div>