<?php
session_start();
include '../config/koneksi.php';

if (!isset($_POST['id_peminjaman'])) {
    die("ID tidak ditemukan!");
}

$id = intval($_POST['id_peminjaman']);
$tgl_kembali_asli = $_POST['tanggal_kembali_asli'];
$tgl_dikembalikan = date('Y-m-d');

// ambil data peminjaman
$data = mysqli_query($conn, "
SELECT * FROM peminjaman WHERE id=$id
");

$row = mysqli_fetch_assoc($data);

if (!$row) {
    die("Data tidak ditemukan!");
}

$id_user = $row['id_user'];
$id_alat = $row['id_alat'];
$jumlah = $row['jumlah'];

// ==========================
// HITUNG DENDA
// ==========================
$selisih = (strtotime($tgl_dikembalikan) - strtotime($tgl_kembali_asli)) / 86400;

$denda = 0;
if ($selisih > 0) {
    $denda = $selisih * 5000;
}

// ==========================
// UPDATE PEMINJAMAN
// ==========================
mysqli_query($conn, "
UPDATE peminjaman 
SET status = 'dikembalikan',
    tanggal_dikembalikan = '$tgl_dikembalikan',
    denda = '$denda'
WHERE id = $id
");

// ==========================
// UPDATE STOK BARANG
// ==========================
mysqli_query($conn, "
UPDATE alat 
SET stok = stok + $jumlah 
WHERE id=$id_alat
");

// ==========================
// LOG AKTIVITAS
// ==========================
mysqli_query($conn, "
INSERT INTO log_aktivitas (id_user, aktivitas)
VALUES ('$id_user', 'Mengembalikan alat')
");

// ==========================
// KEMBALI KE HALAMAN
// ==========================
$_SESSION['success'] = "Pengembalian berhasil! Denda: Rp " . number_format($denda,0,',','.');

header("Location: pengembalian.php");
exit;
?>