<?php
require "db.php";
require "phpMQTT.php";

$server = "192.168.4.2";
$port   = 1883;
$client_id = "web_listener_" . rand();

$mqtt = new phpMQTT($server, $port, $client_id);

if (!$mqtt->connect()) {
    die("MQTT connection failed\n");
}

echo "MQTT CONNECTED\n";

$mqtt->subscribe([
    "smartpill/data" => ["qos" => 0, "function" => "handleData"]
], 0);

while ($mqtt->proc()) {}

$mqtt->close();

function handleData($topic, $msg) {
    global $conn;

    echo "Topic: $topic\n";
    echo "Message: $msg\n";

    $data = json_decode($msg, true);
    if (!$data) {
        echo "Invalid JSON\n";
        return;
    }

// Jika obat_id tidak ada di JSON, pakai default 1
$obat_id = isset($data['obat_id']) ? $data['obat_id'] : 1;
    $berat   = $data['berat'];
    $status  = strtoupper($data['status']);
    $waktu = isset($data['waktu']) ? date("Y-m-d H:i:s", (int)$data['waktu']) : date("Y-m-d H:i:s");

    $stmt = $conn->prepare(
        "INSERT INTO obat_log (obat_id, berat, status, waktu)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("idss", $obat_id, $berat, $status, $waktu);
    $stmt->execute();
    $stmt->close();

    echo "✔ DATA SAVED\n";
}
