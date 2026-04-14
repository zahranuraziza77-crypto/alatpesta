<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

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
    <title>Data Peminjaman</title>

    <style>
        body {
            font-family: 'Segoe UI';
            background: #f4f6fb;
        }

        .content {
            margin-left: 250px;
            padding: 25px;
             padding-left: 45px;
        }


        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            border-collapse: collapse;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        th, td {
        padding: 7px 10px;   
        text-align: center;
        font-size: 12px;    
        }

        table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    border-collapse: collapse;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    line-height: 1; /* 🔥 rapatkan tinggi baris */
}

        th {
            background: #673999;
            color: white;
            line-height: 1.9;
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

        .edit { background: #3498db; }
        .hapus { background: #e74c3c; }

        /* 🔥 STATUS JADI TOMBOL */
        .status-btn {
    display: inline-block;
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

    <h2>📋 Data Peminjaman</h2>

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
        
            // default status
            $status = $row['status_pengembalian'] ?? 'dipinjam';
        ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['nama_alat'] ?></td>
            <td><?= $row['jumlah'] ?></td>
            <td><?= $row['tanggal_pinjam'] ?></td>
            <td><?= $row['tanggal_kembali'] ?></td>

            <!-- 🔥 STATUS JADI TOMBOL -->
            <td>
    <?php 
    $status = $row['status_pengembalian'] ?? 'dipinjam';
    ?>

    <span class="status-btn <?= $status ?>">
        <?= $status ?>
    </span>
</td>

            <!-- AKSI -->
            <td>
                <a href="edit_peminjaman.php?id=<?= $row['id'] ?>" class="btn edit">
                    Edit
                </a>

                <a href="hapus_peminjaman.php?id=<?= $row['id'] ?>" 
                   class="btn hapus"
                   onclick="return confirm('Yakin ingin hapus data ini?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>