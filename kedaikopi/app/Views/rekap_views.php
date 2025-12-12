<style>
.card-cafe {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    padding: 24px;
    margin-bottom: 20px;
}

.btn-tahun-ini {
    background-color: #17a2b8;
    color: white;
    border: none;
    font-weight: bold;
    padding: 6px 16px;
    border-radius: 4px;
}

.btn-icon {
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 4px;
    border: none;
}

.table-custom {
    margin-top: 20px;
}

.table-custom thead th {
    background-color: #f8f9fa;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    padding: 12px;
}

.table-custom tbody td {
    padding: 12px;
    vertical-align: middle;
}

.badge-rank {
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: bold;
}
</style>

<!-- Best Seller Section -->
<div class="card-cafe">
    <div class="d-flex align-items-center gap-2 mb-3">
        <h5 style="margin:0; font-weight:600;">🏆 Best Seller</h5>
    </div>
    
    <?php 
    // Query untuk Best Seller - JOIN menggunakan kode_produk
    try {
        $stmtBestSeller = $pdo->query("
            SELECT 
                p.nama_produk as nama_produk,
                SUM(t.jumlah) as total_terjual,
                SUM(t.total_harga) as total_pendapatan
            FROM transaksi t
            JOIN produk p ON t.nama_produk = p.kode_produk
            GROUP BY p.kode_produk, p.nama_produk
            ORDER BY total_terjual DESC
            LIMIT 5
        ");
        $bestSellers = $stmtBestSeller->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $bestSellers = [];
        echo "<div class='alert alert-danger'>Error Best Seller: " . $e->getMessage() . "</div>";
    }
    ?>
    
    <?php if (!empty($bestSellers)): ?>
        <table class="table table-custom">
            <thead>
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
                                <span class="badge-rank" style="background-color:#ffc107; color:#000;">🥇 1</span>
                            <?php elseif ($index === 1): ?>
                                <span class="badge-rank" style="background-color:#c0c0c0; color:#000;">🥈 2</span>
                            <?php elseif ($index === 2): ?>
                                <span class="badge-rank" style="background-color:#cd7f32; color:#fff;">🥉 3</span>
                            <?php else: ?>
                                <span class="badge-rank" style="background-color:#e9ecef; color:#000;"><?=$index + 1?></span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?=htmlspecialchars($item['nama_produk'])?></strong></td>
                        <td><?=$item['total_terjual']?></td>
                        <td>Rp <?=number_format($item['total_pendapatan'], 0, ',', '.')?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-muted text-center">Belum ada data penjualan</p>
    <?php endif; ?>
</div>

<!-- Penjualan Per Tanggal Section -->
<div class="card-cafe">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 style="margin:0; font-weight:600;">Penjualan</h5>
        <div class="d-flex gap-2">
            <button class="btn-tahun-ini" onclick="setDefaultDate()">TAHUN INI</button>
            <button class="btn-icon" style="background-color:#ffc107;">📊</button>
            <button class="btn-icon" style="background-color:#28a745; color:white;">📈</button>
            <button class="btn-icon" style="background-color:#17a2b8; color:white;">●</button>
        </div>
    </div>
    
    <!-- Filter Tanggal -->
    <form method="GET" action="" class="row g-3 mb-3" id="filterForm">
        <input type="hidden" name="p" value="rekap_penjualan">
        <div class="col-md-4">
            <label class="form-label" style="font-weight:500;">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" id="tanggalMulai" class="form-control" 
                   value="<?=htmlspecialchars($tanggalMulai ?? date('Y-m-01'))?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" style="font-weight:500;">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" id="tanggalAkhir" class="form-control" 
                   value="<?=htmlspecialchars($tanggalAkhir ?? date('Y-m-d'))?>" required>
        </div>
        <div class="col-md-4 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary" style="background-color:#17a2b8; border:none;">Filter</button>
            <a href="?p=rekap_penjualan" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <!-- Ringkasan Total -->
    <?php if (isset($totalData) && !empty($totalData) && $totalData['TotalTransaksi'] > 0): ?>
        <div class="alert alert-info mb-3">
            <strong>📊 Ringkasan Periode:</strong> 
            <?=date('d M Y', strtotime($tanggalMulai ?? date('Y-m-01')))?> - <?=date('d M Y', strtotime($tanggalAkhir ?? date('Y-m-d')))?><br>
            <div class="mt-2">
                Penjualan: <strong>Rp <?=number_format($totalData['TotalPenjualan'], 0, ',', '.')?></strong> | 
                Transaksi: <strong><?=$totalData['TotalTransaksi']?></strong> | 
                Item: <strong><?=$totalData['TotalItem']?></strong>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Tabel Data Penjualan -->
    <table class="table table-custom">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Penjualan</th>
                <th>Transaksi</th>
                <th>Item</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($dailySales) && !empty($dailySales)): ?>
                <?php foreach ($dailySales as $row): ?>
                    <tr>
                        <td><?=htmlspecialchars($row['TanggalFormat'])?></td>
                        <td>Rp <?=number_format($row['Penjualan'], 0, ',', '.')?></td>
                        <td><?=$row['Transaksi']?></td>
                        <td><?=$row['Item']?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">Tidak ada data untuk periode yang dipilih</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function setDefaultDate() {
    const now = new Date();
    const startOfYear = new Date(now.getFullYear(), 0, 1);
    
    document.getElementById('tanggalMulai').value = startOfYear.toISOString().split('T')[0];
    document.getElementById('tanggalAkhir').value = now.toISOString().split('T')[0];
    
    document.getElementById('filterForm').submit();
}
</script>