<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan!");
}

$id = intval($_GET['id']);

// ambil data
$data = mysqli_query($conn, "
    SELECT peminjaman.*, alat.nama_alat 
    FROM peminjaman
    JOIN alat ON peminjaman.id_alat = alat.id
    WHERE peminjaman.id = $id
");

$p = mysqli_fetch_assoc($data);

if (!$p) {
    die("Data tidak ditemukan!");
}

// proses update
if (isset($_POST['update'])) {

    $jumlah = $_POST['jumlah'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];

    mysqli_query($conn, "
        UPDATE peminjaman SET
        jumlah = '$jumlah',
        tanggal_pinjam = '$tgl_pinjam',
        tanggal_kembali = '$tgl_kembali'
        WHERE id = $id
    ");

    echo "<script>
        alert('Data berhasil diupdate!');
        window.location='peminjaman.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Peminjaman</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f5f5f5;
        }

        .card {
            width: 350px;
            background: #fff;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
            font-size: 20px;
            color: #333;
        }

        .back {
            display: inline-block;
            margin-bottom: 10px;
            text-decoration: none;
            font-size: 13px;
            color: #6a11cb;
        }

        .back:hover {
            text-decoration: underline;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 14px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 13px;
        }

        input[readonly] {
            background: #eee;
            text-align: center;
        }

        button {
            width: 100%;
            padding: 11px;
            background: linear-gradient(135deg, #6a11cb, #8e44ad);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="card">

    <a href="peminjaman.php" class="back">← Kembali</a>

    <h2>✏️ Edit Peminjaman</h2>

    <form method="POST">

        <label>Nama Alat</label>
        <input type="text" value="<?= $p['nama_alat'] ?>" readonly>

        <label>Jumlah</label>
        <input type="number" name="jumlah" value="<?= $p['jumlah'] ?>" required>

        <label>Tanggal Pinjam</label>
        <input type="date" name="tgl_pinjam" value="<?= $p['tanggal_pinjam'] ?>" required>

        <label>Tanggal Kembali</label>
        <input type="date" name="tgl_kembali" value="<?= $p['tanggal_kembali'] ?>" required>

        <button type="submit" name="update">Update</button>

    </form>

</div>

</body>
</html>