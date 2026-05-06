<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['usage_id'])) {
    $usage_id = $_SESSION['usage_id'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $waktu_keluar = date('Y-m-d H:i:s');

    // Ambil data penggunaan
    $stmt = $conn->prepare("SELECT * FROM komputer_usage WHERE id = ?");
    $stmt->bind_param("i", $usage_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $usage = $result->fetch_assoc();

    if ($usage) {
        $waktu_masuk = new DateTime($usage['waktu_masuk']);
        $waktu_keluar_dt = new DateTime($waktu_keluar);
        $durasi = $waktu_masuk->diff($waktu_keluar_dt);
        $durasi_str = $durasi->format('%h jam %i menit %s detik');

        // Update data penggunaan
        $stmt = $conn->prepare("UPDATE komputer_usage SET waktu_keluar = ?, durasi = ?, status = 'selesai' WHERE id = ?");
        $stmt->bind_param("ssi", $waktu_keluar, $durasi_str, $usage_id);
        $stmt->execute();

        // Catat log aktivitas
        $stmt = $conn->prepare("INSERT INTO activity_logs (action, waktu, ip_address, komputer_usage_id) VALUES ('force_end', NOW(), ?, ?)");
        $stmt->bind_param("si", $ip_address, $usage_id);
        $stmt->execute();
    }

    // Hapus session
    unset($_SESSION['usage_id']);
    unset($_SESSION['nama_santri']);
    unset($_SESSION['waktu_masuk']);
}
?>