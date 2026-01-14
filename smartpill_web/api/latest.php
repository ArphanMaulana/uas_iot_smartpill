<?php
include "../koneksi.php";

$data = [];

/* Obat terakhir */
$obat = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM obat ORDER BY id DESC LIMIT 1")
);

if ($obat) {
    $taken = mysqli_num_rows(
        mysqli_query($conn,
            "SELECT id FROM obat_log 
             WHERE obat_id='{$obat['id']}' 
             AND status='diambil'"
        )
    );

    $stok_sisa = $obat['stok'] - $taken;
    if ($stok_sisa < 0) $stok_sisa = 0;

    $log = mysqli_fetch_assoc(
        mysqli_query($conn,
            "SELECT * FROM obat_log 
             WHERE obat_id='{$obat['id']}' 
             ORDER BY id DESC LIMIT 1"
        )
    );

    $data = [
        "nama" => $obat['nama_obat'],
        "stok_sisa" => $stok_sisa,
        "berat" => $log['berat'] ?? 0,
        "status" => $log['status'] ?? "-",
        "waktu" => $log['waktu'] ?? "-"
    ];
}

header("Content-Type: application/json");
echo json_encode($data);
