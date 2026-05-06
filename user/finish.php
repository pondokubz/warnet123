<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['usage_id'])) {
    header("Location: index.php");
    exit();
}

$usage_id = $_SESSION['usage_id'];

// Ambil data penggunaan
$stmt = $conn->prepare("SELECT * FROM komputer_usage WHERE id = ?");
$stmt->bind_param("i", $usage_id);
$stmt->execute();
$result = $stmt->get_result();
$usage = $result->fetch_assoc();

if (!$usage) {
    header("Location: index.php");
    exit();
}

// Jika form disubmit (user menekan "Selesai")
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $waktu_keluar = date('Y-m-d H:i:s');
    $waktu_masuk = new DateTime($usage['waktu_masuk']);
    $waktu_keluar_dt = new DateTime($waktu_keluar);
    $durasi = $waktu_masuk->diff($waktu_keluar_dt);
    $durasi_str = $durasi->format('%h jam %i menit %s detik');

    // Update data penggunaan
    $stmt = $conn->prepare("UPDATE komputer_usage SET waktu_keluar = ?, durasi = ?, status = 'selesai' WHERE id = ?");
    $stmt->bind_param("ssi", $waktu_keluar, $durasi_str, $usage_id);
    $stmt->execute();

    // Catat log aktivitas
    $stmt = $conn->prepare("INSERT INTO activity_logs (action, waktu, ip_address, komputer_usage_id) VALUES ('end', NOW(), ?, ?)");
    $stmt->bind_param("si", $usage['ip_address'], $usage_id);
    $stmt->execute();

    // Hapus session
    unset($_SESSION['usage_id']);
    unset($_SESSION['nama_santri']);
    unset($_SESSION['waktu_masuk']);

    $message = "Terima kasih, " . htmlspecialchars($usage['nama_santri']) . "! Durasi penggunaan: " . $durasi_str;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selesai - Pendataan Komputer</title>
    <link rel="stylesheet" href="/komputer_usage/assets/style.css">
</head>
<body>
    <div class="container">
        <?php if (isset($message)): ?>
            <div class="notification">
                <?php echo $message; ?>
                <br><br>
                <a href="index.php" class="btn">Kembali ke Halaman Utama</a>
            </div>
        <?php else: ?>
            <h1>Selesai Menggunakan Komputer</h1>
            <p>Anda sedang menggunakan komputer sejak <strong><?php echo date('d M Y H:i:s', strtotime($usage['waktu_masuk'])); ?></strong>.</p>
            <p>Keperluan: <strong><?php echo htmlspecialchars($usage['keperluan']); ?></strong></p>
            <p>Penanggung Jawab: <strong><?php echo htmlspecialchars($usage['penanggung_jawab']); ?></strong></p>

            <form method="POST">
                <button type="submit" class="btn">Selesai</button>
            </form>
        <?php endif; ?>
    </div>

    <script>
        // Deteksi jika user menutup tab
        window.addEventListener('beforeunload', function(e) {
            <?php if (isset($_SESSION['usage_id'])): ?>
            navigator.sendBeacon('/komputer_usage/user/force_end.php');
            <?php endif; ?>
            return null;
        });
    </script>
</body>
</html>