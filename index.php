<?php
require_once __DIR__ . '/includes/auth.php';
cek_login();
require_once __DIR__ . '/config/koneksi.php';

$page_title = "Dashboard";
$page_sub   = "Ringkasan aktivitas kasir hari ini";

// Statistik: transaksi hari ini, pendapatan hari ini, total produk, stok menipis
$today = date('Y-m-d');

$q1 = $koneksi->query("SELECT COUNT(*) AS jml FROM tb_transaksi WHERE DATE(tanggal) = '$today'");
$trx_hari_ini = $q1->fetch_assoc()['jml'];

$q2 = $koneksi->query("SELECT COALESCE(SUM(grand_total),0) AS total FROM tb_transaksi WHERE DATE(tanggal) = '$today'");
$pendapatan_hari_ini = $q2->fetch_assoc()['total'];

$q3 = $koneksi->query("SELECT COUNT(*) AS jml FROM tb_produk");
$total_produk = $q3->fetch_assoc()['jml'];

$q4 = $koneksi->query("SELECT COUNT(*) AS jml FROM tb_produk WHERE stok <= 10");
$stok_menipis = $q4->fetch_assoc()['jml'];

// Transaksi terbaru
$q5 = $koneksi->query("SELECT t.*, u.nama_lengkap FROM tb_transaksi t JOIN tb_user u ON t.id_user = u.id_user ORDER BY t.tanggal DESC LIMIT 8");

// Produk terlaris (all-time, top 5)
$q6 = $koneksi->query("
    SELECT p.nama_produk, SUM(d.qty) AS total_terjual
    FROM tb_transaksi_detail d
    JOIN tb_produk p ON d.id_produk = p.id_produk
    GROUP BY d.id_produk
    ORDER BY total_terjual DESC
    LIMIT 5
");

include __DIR__ . '/includes/header.php';
?>

<div class="grid-cards">
    <div class="stat-card" style="--card-color:#6D28D9">
        <span class="stat-icon">🧾</span>
        <div class="stat-value"><?= $trx_hari_ini ?></div>
        <div class="stat-label">Transaksi Hari Ini</div>
    </div>
    <div class="stat-card" style="--card-color:#F59E0B">
        <span class="stat-icon">💰</span>
        <div class="stat-value">Rp<?= number_format($pendapatan_hari_ini,0,',','.') ?></div>
        <div class="stat-label">Pendapatan Hari Ini</div>
    </div>
    <div class="stat-card" style="--card-color:#14B8A6">
        <span class="stat-icon">📦</span>
        <div class="stat-value"><?= $total_produk ?></div>
        <div class="stat-label">Total Produk</div>
    </div>
    <div class="stat-card" style="--card-color:#EF4444">
        <span class="stat-icon">⚠️</span>
        <div class="stat-value"><?= $stok_menipis ?></div>
        <div class="stat-label">Produk Stok Menipis (&le;10)</div>
    </div>
</div>

<div class="pos-layout" style="grid-template-columns: 1.4fr 1fr;">
    <div class="card">
        <div class="card-header">
            <h3>🕓 Transaksi Terbaru</h3>
            <a href="riwayat/index.php" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div class="table-wrap">
            <table class="tbl">
                <thead>
                <tr><th>No. Transaksi</th><th>Kasir</th><th>Tanggal</th><th>Grand Total</th></tr>
                </thead>
                <tbody>
                <?php if ($q5->num_rows === 0): ?>
                    <tr><td colspan="4" style="text-align:center; color:#999;">Belum ada transaksi</td></tr>
                <?php endif; ?>
                <?php while ($row = $q5->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['no_transaksi']) ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                        <td><b>Rp<?= number_format($row['grand_total'],0,',','.') ?></b></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>🔥 Produk Terlaris</h3></div>
        <?php if ($q6->num_rows === 0): ?>
            <p style="color:#999;">Belum ada data penjualan</p>
        <?php endif; ?>
        <?php $i=1; while ($row = $q6->fetch_assoc()): ?>
            <div class="cart-item">
                <span>#<?= $i++ ?> <?= htmlspecialchars($row['nama_produk']) ?></span>
                <b style="color:var(--clr-primary)"><?= $row['total_terjual'] ?> terjual</b>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
