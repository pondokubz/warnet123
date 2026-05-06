<?php
require_once __DIR__ . '../../includes/auth.php';
require_once __DIR__ . '../../config/database.php';
require_once __DIR__ . '../../includes/function.php';

// Ambil data penggunaan komputer
$stmt = $conn->prepare("SELECT * FROM komputer_usage ORDER BY waktu_masuk DESC");
$stmt->execute();
$result = $stmt->get_result();
$usage_data = $result->fetch_all(MYSQLI_ASSOC);

// Ambil data aktivitas
$stmt = $conn->prepare("
    SELECT al.*, ku.nama_santri, ku.keperluan
    FROM activity_logs al
    LEFT JOIN komputer_usage ku ON al.komputer_usage_id = ku.id
    ORDER BY al.waktu DESC
    LIMIT 20
");
$stmt->execute();
$activity_result = $stmt->get_result();
$activity_data = $activity_result->fetch_all(MYSQLI_ASSOC);

// Ambil statistik
$stmt = $conn->prepare("SELECT COUNT(*) AS total_usage FROM komputer_usage");
$stmt->execute();
$total_usage = $stmt->get_result()->fetch_assoc()['total_usage'];

$stmt = $conn->prepare("SELECT COUNT(*) AS active_usage FROM komputer_usage WHERE status = 'aktif'");
$stmt->execute();
$active_usage = $stmt->get_result()->fetch_assoc()['active_usage'];

// Ambil data untuk grafik (penggunaan per hari)
$stmt = $conn->prepare("
    SELECT
        DATE(waktu_masuk) AS tanggal,
        COUNT(*) AS jumlah
    FROM
        komputer_usage
    GROUP BY
        DATE(waktu_masuk)
    ORDER BY
        tanggal DESC
    LIMIT 7
");
$stmt->execute();
$chart_data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pondok Ubz</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="/komputer_usage/assets/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="/komputer_usage/assets/css/fontawesome.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="/komputer_usage/assets/css/animate.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/komputer_usage/assets/css/style.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stat-card-2 {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .stat-card-3 {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        .table th {
            background: #667eea;
            color: white;
        }
        .status-aktif {
            color: #28a745;
            font-weight: bold;
        }
        .status-selesai {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <i class="fas fa-computer fa-2x text-white"></i>
                        <h4 class="text-white mt-2">Pondok Ubz</h4>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active text-white" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard Admin
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-calendar me-1"></i> Hari Ini
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card stat-card p-3 text-center animate__animated animate__fadeIn">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <h3 class="mb-0"><?php echo $total_usage; ?></h3>
                            <p class="mb-0">Total Penggunaan</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card-2 p-3 text-center animate__animated animate__fadeIn" style="animation-delay: 0.2s;">
                            <i class="fas fa-desktop fa-2x mb-2"></i>
                            <h3 class="mb-0"><?php echo $active_usage; ?></h3>
                            <p class="mb-0">Komputer Aktif</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card-3 p-3 text-center animate__animated animate__fadeIn" style="animation-delay: 0.4s;">
                            <i class="fas fa-clock fa-2x mb-2"></i>
                            <h3 class="mb-0"><?php echo date('H:i:s'); ?></h3>
                            <p class="mb-0">Waktu Sekarang</p>
                        </div>
                    </div>
                </div>

                <!-- Grafik -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card p-3 animate__animated animate__fadeIn">
                            <h5 class="mb-3"><i class="fas fa-chart-line me-2"></i> Statistik Penggunaan (7 Hari Terakhir)</h5>
                            <canvas id="usageChart" height="80"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Tabel Data -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card p-3 animate__animated animate__fadeIn">
                            <h5 class="mb-3"><i class="fas fa-table me-2"></i> Data Penggunaan Komputer</h5>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama Santri</th>
                                            <th>Keperluan</th>
                                            <th>Penanggung Jawab</th>
                                            <th>Waktu Masuk</th>
                                            <th>Waktu Keluar</th>
                                            <th>Durasi</th>
                                            <th>Status</th>
                                            <th>Komputer (IP)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($usage_data as $data): ?>
                                            <tr>
                                                <td><?php echo $data['id']; ?></td>
                                                <td><?php echo htmlspecialchars($data['nama_santri']); ?></td>
                                                <td><?php echo htmlspecialchars($data['keperluan']); ?></td>
                                                <td><?php echo htmlspecialchars($data['penanggung_jawab']); ?></td>
                                                <td><?php echo date('d M Y H:i:s', strtotime($data['waktu_masuk'])); ?></td>
                                                <td>
                                                    <?php if ($data['waktu_keluar']): ?>
                                                        <?php echo date('d M Y H:i:s', strtotime($data['waktu_keluar'])); ?>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo $data['durasi'] ?? '-'; ?></td>
                                                <td class="status-<?php echo $data['status']; ?>">
                                                    <?php echo strtoupper($data['status']); ?>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars(getHostnameFromIP($data['ip_address'])); ?>
                                                    <br>
                                                    <small class="text-muted"><?php echo $data['ip_address']; ?></small>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Log Aktivitas -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card p-3 animate__animated animate__fadeIn">
                            <h5 class="mb-3"><i class="fas fa-clipboard-list me-2"></i> Log Aktivitas Terbaru</h5>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Waktu</th>
                                            <th>Aksi</th>
                                            <th>Nama Santri</th>
                                            <th>Keperluan</th>
                                            <th>IP Address</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($activity_data as $activity): ?>
                                            <tr>
                                                <td><?php echo date('d M Y H:i:s', strtotime($activity['waktu'])); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php
                                                        if ($activity['action'] == 'start') echo 'success';
                                                        elseif ($activity['action'] == 'end') echo 'primary';
                                                        else echo 'danger';
                                                    ?>">
                                                        <?php echo htmlspecialchars($activity['action']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo htmlspecialchars($activity['nama_santri'] ?? '-'); ?></td>
                                                <td><?php echo htmlspecialchars($activity['keperluan'] ?? '-'); ?></td>
                                                <td><?php echo $activity['ip_address']; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="/komputer_usage/assets/js/sweetalert2.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="/komputer_usage/assets/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="/komputer_usage/assets/js/chart.min.js"></script>
    <!-- Custom JS -->
    <script>
        // Grafik penggunaan
        const ctx = document.getElementById('usageChart').getContext('2d');
        const labels = [<?php foreach ($chart_data as $data) echo '"' . date('d M', strtotime($data['tanggal'])) . '",'; ?>];
        const data = [<?php foreach ($chart_data as $data) echo $data['jumlah'] . ','; ?>];

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Penggunaan',
                    data: data,
                    backgroundColor: 'rgba(102, 126, 234, 0.2)',
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Penggunaan: ' + context.parsed.y + ' kali';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Fungsi untuk mendapatkan hostname dari IP (simulasi)
        function getHostnameFromIP(ip) {
            // Dalam implementasi nyata, Anda bisa menggunakan AJAX untuk fetch hostname
            return ip; // Default: tampilkan IP
        }
    </script>
</body>
</html>