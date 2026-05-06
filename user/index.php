<?php
session_start();
// Cek apakah user sudah memulai sesi penggunaan
if (isset($_SESSION['usage_id'])) {
    // Jika sudah ada sesi, arahkan ke halaman konfirmasi selesai
    header("Location: /komputer_usage/user/finish.php");
    exit();
}

// Ambil IP address user
$ip_address = $_SERVER['REMOTE_ADDR'];

// Cek apakah ada data penggunaan yang masih aktif dari IP ini
require_once __DIR__ . '/../config/database.php';
$stmt = $conn->prepare("SELECT id FROM komputer_usage WHERE ip_address = ? AND status = 'aktif' LIMIT 1");
$stmt->bind_param("s", $ip_address);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $_SESSION['usage_id'] = $row['id'];
    header("Location: /komputer_usage/user/finish.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendataan Penggunaan Komputer - Pondok Ubz</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Pendataan Penggunaan Komputer</h1>
        <p>Silakan isi form di bawah untuk memulai penggunaan komputer.</p>

        <form id="usageForm" action="process.php" method="POST">
            <div class="form-group">
                <label for="nama_santri">Nama Santri:</label>
                <input type="text" id="nama_santri" name="nama_santri" required>
            </div>

            <div class="form-group">
                <label for="keperluan">Keperluan:</label>
                <select id="keperluan" name="keperluan" required>
                    <option value="">-- Pilih Keperluan --</option>
                    <option value="Belajar">Belajar</option>
                    <option value="Cetak Dokumen">Cetak Dokumen</option>
                    <option value="Tugas Sekolah">Tugas Sekolah</option>
                    <option value="Penelitian">Penelitian</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label for="penanggung_jawab">Penanggung Jawab (Ustad/Asatidz):</label>
                <select id="penanggung_jawab" name="penanggung_jawab" required>
                    <option value="">-- Pilih Penanggung Jawab --</option>
                    <option value="Ustad Ahmad">Ustad Ahmad</option>
                    <option value="Ustad Budi">Ustad Budi</option>
                    <option value="Ustad Candra">Ustad Candra</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label for="catatan">Catatan (Opsional):</label>
                <textarea id="catatan" name="catatan"></textarea>
            </div>

            <button type="submit" class="btn">Mulai Menggunakan Komputer</button>
        </form>
    </div>

    <script>
        // Deteksi jika user menutup tab
        window.addEventListener('beforeunload', function(e) {
            <?php if (isset($_SESSION['usage_id'])): ?>
            // Jika ada sesi aktif, catat sebagai "force_end"
            navigator.sendBeacon('/komputer_usage/user/force_end.php');
            <?php endif; ?>
            return null;
        });
    </script>
</body>
</html>