<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// ambil data log
$log = mysqli_query($conn, "SELECT * FROM log_aktivitas ORDER BY waktu DESC");

// hitung kategori aktivitas
$login = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM log_aktivitas WHERE aktivitas LIKE '%Login%'"));
$pinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM log_aktivitas WHERE aktivitas LIKE '%peminjaman%'"));
$kembali = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM log_aktivitas WHERE aktivitas LIKE '%Mengembalikan%'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Log Aktivitas</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Segoe UI';
            background: #f4f6fb;
            margin: 0;
        }

        .container {
            margin-left: 250px;
            padding: 25px;
            padding-left: 40px;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        /* 🔥 FLEX CHART + INFO */
        .flex-chart {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 30px;
        }

        /* CHART KIRI */
        .chart-box {
            width: 260px;
            height: 260px;
        }

        /* INFO KANAN */
        .info-box {
            flex: 1;
            background: #fafafa;
            padding: 15px;
            border-radius: 10px;
            font-size: 14px;
        }

        .info-box h3 {
            margin-bottom: 10px;
        }

        /* TABEL */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #6a11cb;
            color: white;
            padding: 8px;
            font-size: 13px;
        }

        td {
            padding: 8px;
            text-align: center;
            font-size: 12px;
        }

        h2 {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="container">

    <h2>📊 Log Aktivitas User</h2>

    <!-- 🔥 CHART + INFO -->
    <div class="box flex-chart">

        <!-- CHART -->
        <div class="chart-box">
            <canvas id="myChart"></canvas>
        </div>

        <!-- INFO -->
        <div class="info-box">
            <h3>📌 Ringkasan Aktivitas</h3>
            <p>🔐 Login: <b><?= $login['total']; ?></b></p>
            <p>📦 Peminjaman: <b><?= $pinjam['total']; ?></b></p>
            <p>🔄 Pengembalian: <b><?= $kembali['total']; ?></b></p>
        </div>

    </div>

    <!-- TABEL -->
    <div class="box">
        <table>
            <tr>
                <th>No</th>
                <th>ID User</th>
                <th>Aktivitas</th>
                <th>Waktu</th>
            </tr>

            <?php $no=1; while ($row = mysqli_fetch_assoc($log)) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['id_user']; ?></td>
                <td><?= $row['aktivitas']; ?></td>
                <td><?= $row['waktu']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

<!-- CHART -->
<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Login', 'Peminjaman', 'Pengembalian'],
        datasets: [{
            data: [
                <?= $login['total']; ?>,
                <?= $pinjam['total']; ?>,
                <?= $kembali['total']; ?>
            ],
            backgroundColor: [
                '#4e73df',
                '#f6c23e',
                '#1cc88a'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

</body>
</html>