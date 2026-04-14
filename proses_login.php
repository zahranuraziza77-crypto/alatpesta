<?php
session_start();
include '../config/koneksi.php';

$email = $_POST['email'];
$password = md5($_POST['password']);

$query = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['id'] = $data['id'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role'];

    header("Location: ../admin/dashboard.php");
} else {
    header("Location: login.php?error=1");
}
?>