<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_santri = $_POST['nama_santri'];
    $keperluan = $_POST['keperluan'];
    $penanggung_jawab = $_POST['penanggung_jawab'];
    $catatan = $_POST['catatan'] ?? '';
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $waktu_masuk = date('Y-m-d H:i:s');

    // Simpan data penggunaan
    $stmt = $conn->prepare("INSERT INTO komputer_usage (nama_santri, keperluan, penanggung_jawab, waktu_masuk, catatan, ip_address, status) VALUES (?, ?, ?, ?, ?, ?, 'aktif')");
    $stmt->bind_param("ssssss", $nama_santri, $keperluan, $penanggung_jawab, $waktu_masuk, $catatan, $ip_address);
    $stmt->execute();
    $usage_id = $stmt->insert_id;

    // Simpan ke session
    $_SESSION['usage_id'] = $usage_id;
    $_SESSION['nama_santri'] = $nama_santri;
    $_SESSION['waktu_masuk'] = $waktu_masuk;

    // Catat log aktivitas
    $stmt = $conn->prepare("INSERT INTO activity_logs (action, waktu, ip_address, komputer_usage_id) VALUES ('start', NOW(), ?, ?)");
    $stmt->bind_param("si", $ip_address, $usage_id);
    $stmt->execute();

    // Redirect ke halaman konfirmasi
    header("Location: finish.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>