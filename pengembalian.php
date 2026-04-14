<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// ambil data peminjaman + status pengembalian
$data = mysqli_query($conn, "
    SELECT peminjaman.*, 
           alat.nama_alat, 
           user.nama,
           pengembalian.status AS status_pengembalian
    FROM peminjaman
    JOIN alat ON peminjaman.id_alat = alat.id
    JOIN user ON peminjaman.id_user = user.id
    LEFT JOIN pengembalian 
        ON pengembalian.id_peminjaman = peminjaman.id
    ORDER BY peminjaman.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pengembalian</title>

    <style>
        body {
            font-family: 'Segoe UI';
            background: #f4f6fb;
        }

        .content {
            margin-left: 250px;
            padding: 25px; 
             padding-left: 43px;
        }

        table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    border-collapse: collapse;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    line-height: 1.4; /* 🔥 rapatkan tinggi baris */
}

        th, td {
        padding: 10px 10px;   
        text-align: center;
        font-size: 12px;    
        }

        th {
            background: #8e44ad;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .btn {
            padding: 6px 10px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }

        .kembali {
            background: green;
        }

        .status {
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
        }

        .dipinjam {
            background: orange;
            color: white;
        }

        .dikembalikan {
            background: green;
            color: white;
        }

        .terlambat {
            background: red;
            color: white;
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <h2>🔄 Data Pengembalian</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama User</th>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while ($row = mysqli_fetch_assoc($data)) { 
        
            $status = $row['status_pengembalian'] ?? 'dipinjam';
        ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['nama_alat'] ?></td>
            <td><?= $row['jumlah'] ?></td>
            <td><?= $row['tanggal_pinjam'] ?></td>
            <td><?= $row['tanggal_kembali'] ?></td>

            <!-- STATUS -->
            <td>
                <span class="status <?= $status ?>">
                    <?= $status ?>
                </span>
            </td>

            <!-- AKSI -->
            <td>
                <?php if ($status == 'dipinjam') { ?>
                    <a href="kembalikan.php?id=<?= $row['id'] ?>" 
                       class="btn kembali"
                       onclick="return confirm('Kembalikan alat ini?')">
                        Kembalikan
                    </a>
                <?php } else { ?>
                    -
                <?php } ?>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>