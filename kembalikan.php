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

$id_peminjaman = intval($_GET['id']);

// ambil data peminjaman
$data = mysqli_query($conn, "
    SELECT * FROM peminjaman WHERE id = $id_peminjaman
");

$p = mysqli_fetch_assoc($data);

if (!$p) {
    die("Data tidak ditemukan!");
}

// cek sudah dikembalikan atau belum
$cek = mysqli_query($conn, "
    SELECT * FROM pengembalian 
    WHERE id_peminjaman = $id_peminjaman
");

if (mysqli_num_rows($cek) > 0) {
    header("Location: pengembalian.php");
    exit;
}

// tanggal sekarang
$tgl_sekarang = date('Y-m-d');

// status
if ($tgl_sekarang > $p['tanggal_kembali']) {
    $status = 'terlambat';

    $telat = (strtotime($tgl_sekarang) - strtotime($p['tanggal_kembali'])) / (60*60*24);
    $denda = $telat * 5000;
} else {
    $status = 'dikembalikan';
    $denda = 0;
}

// simpan
mysqli_query($conn, "
    INSERT INTO pengembalian 
    (id_peminjaman, tanggal_kembali, status, denda)
    VALUES 
    ('$id_peminjaman', '$tgl_sekarang', '$status', '$denda')
");

// update stok
mysqli_query($conn, "
    UPDATE alat 
    SET stok = stok + {$p['jumlah']} 
    WHERE id = {$p['id_alat']}
");

// 🔥 tetap di halaman pengembalian
header("Location: pengembalian.php");
exit;
?>