<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama  = $_POST['nama'];
    $stok  = (int)$_POST['stok'];
    $kali  = (int)$_POST['kali'];
    $dosis = 1;

    // Insert ke tabel obat
    $stmt = $conn->prepare(
        "INSERT INTO obat (nama_obat, dosis, stok, minum_per_hari)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("siii", $nama, $dosis, $stok, $kali);
    $stmt->execute();

    $id_obat = $stmt->insert_id;
    $stmt->close();

    // Insert ke log
    $status = "Obat ditambahkan";
    $waktu  = date("Y-m-d H:i:s");

    $stmt2 = $conn->prepare(
        "INSERT INTO obat_log (obat_id, berat, status, waktu)
         VALUES (?, ?, ?, ?)"
    );
    $stmt2->bind_param("idss", $id_obat, $stok, $status, $waktu);
    $stmt2->execute();
    $stmt2->close();

    header("Location: index.php");
    exit;
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Input Obat</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

<h1>Input Obat</h1>

<?php if (!empty($success)): ?>
<div class="alert success">✅ Obat berhasil disimpan</div>
<?php endif; ?>

<div class="card">
<form method="POST">

    <label>Nama Obat</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Stok Awal</label><br>
    <input type="number" name="stok" required><br><br>

    <label>Berapa Kali Sehari</label><br>
    <input type="number" name="kali" min="1" max="5" required><br><br> 

    <button type="submit">Simpan Obat</button>

</form>
</div>

<div class="nav">
    <a href="index.php">⬅ Kembali</a>
</div>

</div>

</body>
</html>
