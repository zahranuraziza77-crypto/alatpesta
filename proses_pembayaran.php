<?php
session_start();
include '../config/koneksi.php';

$id = $_POST['id'];
$metode = $_POST['metode_bayar'];

// update jadi lunas
$update = mysqli_query($conn, "
UPDATE peminjaman 
SET status_bayar='lunas',
    metode_bayar='$metode',
    tanggal_bayar=NOW()
WHERE id=$id
");

if ($update) {

    $_SESSION['success'] = "Pembayaran berhasil! Status: LUNAS";

    header("Location: pembayaran.php");
    exit;

} else {
    echo "Gagal update pembayaran!";
}
?>