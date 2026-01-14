<?php
include "koneksi.php";

/* =====================
   Ambil obat terakhir
===================== */
$obat = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM obat ORDER BY id DESC LIMIT 1")
);

/* =====================
   Ambil log terakhir
===================== */
$log = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM obat_log ORDER BY id DESC LIMIT 1")
);

$stok_sisa = 0;
$total_diambil = 0;

if ($obat) {
    $total_diambil = mysqli_num_rows(
        mysqli_query($conn, "
            SELECT id FROM obat_log 
            WHERE obat_id='{$obat['id']}' 
            AND status='diambil'
        ")
    );

    $stok_sisa = $obat['stok'] - $total_diambil;
    if ($stok_sisa < 0) $stok_sisa = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Pill Monitor</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

<h1>SMART PILL MONITOR</h1>

<?php if (!$obat): ?>
    <div class="alert warning">
        Belum ada data obat.<br>
        Silakan input obat terlebih dahulu.
    </div>
<?php else: ?>

<!-- ================= OBAT ================= -->
<div class="card">
    <h3>Obat</h3>
    <p><b>Nama:</b> <?= $obat['nama_obat']; ?></p>
    <p><b>Dosis:</b> <?= $obat['dosis']; ?> butir</p>
    <p><b>Minum / Hari:</b> <?= $obat['minum_per_hari']; ?>x</p>
</div>

<!-- ================= STOK ================= -->
<div class="card">
    <h3>Stok</h3>
    <p><b>Stok Awal:</b> <?= $obat['stok']; ?></p>
    <p><b>Sudah Diambil:</b> <?= $total_diambil; ?></p>
    <p><b>Stok Sisa:</b> <?= $stok_sisa; ?></p>
</div>

<!-- ================= STATUS MQTT ================= -->
<div class="card">
    <h3>Status Terakhir</h3>

    <?php if ($log): ?>
        <p><b>Berat:</b> <?= $log['berat']; ?> gram</p>
        <p><b>Status:</b> <?= strtoupper($log['status']); ?></p>
        <p><b>Waktu:</b> <?= $log['waktu']; ?></p>
    <?php else: ?>
        <p>Belum ada data dari ESP</p>
    <?php endif; ?>
</div>

<?php if ($stok_sisa <= 5): ?>
    <div class="alert danger">
        ⚠️ STOK OBAT HAMPIR HABIS
    </div>
<?php endif; ?>

<?php endif; ?>

<!-- ================= NAV ================= -->
<div class="nav">
    <a href="obat.php">➕ Input Obat</a>
    <a href="riwayat.php">📜 Riwayat</a>
</div>

</div>

</body>
</html>
