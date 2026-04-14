<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// ambil data laporan
$query = "
SELECT peminjaman.*, user.nama, alat.nama_alat
FROM peminjaman
JOIN user ON peminjaman.id_user = user.id
JOIN alat ON peminjaman.id_alat = alat.id
ORDER BY peminjaman.id DESC
";

$data = mysqli_query($conn, $query);

// total data
$total = mysqli_num_rows($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman</title>

    <style>
        body {
            font-family: 'Segoe UI';
            background: #f4f6fb;
            margin: 0;
        }

        .container {
            margin-left: 250px;
            padding: 25px;
             padding-left: 45px;
        }

        h2 {
            margin-bottom: 10px;
        }

        .card-summary {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .box {
            flex: 1;
            background: white;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .box h3 {
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        th {
            background: #6a11cb;
            color: white;
            padding: 12px;
            font-size: 14px;
        }

        td {
            padding: 10px;
            text-align: center;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .status {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            color: white;
        }

        .menunggu { background: orange; }
        .disetujui { background: blue; }
        .dikembalikan { background: green; }
        .ditolak { background: red; }

        .denda {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="container">

    <h2>📊 Laporan Peminjaman Alat</h2>

    <!-- SUMMARY -->
    <div class="card-summary">
        <div class="box">
            <h3>Total Data</h3>
            <p><?= $total ?></p>
        </div>

        <div class="box">
            <h3>Total Denda</h3>
            <?php
                $denda_total = mysqli_query($conn, "SELECT SUM(denda) as total FROM peminjaman");
                $d = mysqli_fetch_assoc($denda_total);
            ?>
            <p>Rp <?= number_format($d['total'],0,',','.') ?></p>
        </div>
    </div>

    <!-- TABLE -->
    <table>
        <tr>
            <th>No</th>
            <th>Nama User</th>
            <th>Alat</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th>Denda</th>
        </tr>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['nama_alat']; ?></td>
            <td><?= $row['tanggal_pinjam']; ?></td>
            <td><?= $row['tanggal_kembali']; ?></td>

            <td>
                <span class="status <?= $row['status']; ?>">
                    <?= $row['status']; ?>
                </span>
            </td>

            <td class="denda">
                Rp <?= number_format($row['denda'],0,',','.'); ?>
            </td>
        </tr>

        <?php } ?>
    </table>

</div>

</body>
</html>