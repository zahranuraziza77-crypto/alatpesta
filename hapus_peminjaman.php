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

// ambil data dulu (buat balikin stok)
$data = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id=$id");
$p = mysqli_fetch_assoc($data);

if (!$p) {
    die("Data tidak ditemukan!");
}

// 🔥 BALIKIN STOK
mysqli_query($conn, "
    UPDATE alat 
    SET stok = stok + {$p['jumlah']} 
    WHERE id = {$p['id_alat']}
");

// 🔥 HAPUS DATA PENGEMBALIAN (BIAR BERSIH)
mysqli_query($conn, "
    DELETE FROM pengembalian 
    WHERE id_peminjaman = $id
");

// 🔥 HAPUS PEMINJAMAN
mysqli_query($conn, "
    DELETE FROM peminjaman 
    WHERE id = $id
");

header("Location: peminjaman.php");
exit;
?>