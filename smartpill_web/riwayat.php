<?php
include 'koneksi.php';

// Ambil data riwayat obat, join dengan tabel obat
$data = mysqli_query($conn, "SELECT obat_log.*, obat.nama_obat 
                             FROM obat_log
                             JOIN obat ON obat_log.obat_id = obat.id 
                             ORDER BY waktu DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Riwayat Konsumsi Obat</title>
    <style>
        /* Container utama */
        .container {
            width: 90%;
            max-width: 900px;
            margin: 30px auto;
            font-family: Arial, sans-serif;
        }

        /* Card sekitar tabel */
        .card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }

        /* Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 16px;
        }

        /* Header tabel */
        table th {
            background-color: #4CAF50;
            color: white;
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #ddd;
        }

        /* Sel tabel */
        table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        /* Baris ganjil dan genap */
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        /* Judul */
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        /* Navigasi kembali */
        .nav a {
            display: inline-block;
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        .nav a:hover {
            background-color: #45a049;
        }

        /* Pesan kosong */
        table td[colspan="4"] {
            text-align: center;
            font-style: italic;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Riwayat Konsumsi Obat</h1>

    <div class="card">
        <table>
            <tr>
                <th>Waktu</th>
                <th>Obat</th>
                <th>Status</th>
                <th>Berat/Stok</th>
            </tr>

            <?php if(mysqli_num_rows($data) == 0): ?>
                <tr>
                    <td colspan="4">Belum ada data</td>
                </tr>
            <?php else: ?>
                <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['waktu']); ?></td>
                        <td><?= htmlspecialchars($r['nama_obat']); ?></td>
                        <td><?= htmlspecialchars($r['status']); ?></td>
                        <td><?= htmlspecialchars($r['berat']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>

        </table>
    </div>

    <div class="nav">
        <a href="index.php">⬅ Kembali</a>
    </div>

</div>

</body>
</html>
