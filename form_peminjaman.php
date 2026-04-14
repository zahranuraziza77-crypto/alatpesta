<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID alat tidak ditemukan!");
}

$id_user = $_SESSION['id'];
$id_alat = intval($_GET['id']);

// ambil data alat
$data = mysqli_query($conn, "SELECT * FROM alat WHERE id=$id_alat");
$alat = mysqli_fetch_assoc($data);

if (!$alat) {
    die("Data alat tidak ditemukan!");
}

// ambil data user
$user = mysqli_query($conn, "SELECT * FROM user WHERE id=$id_user");
$u = mysqli_fetch_assoc($user);

// ==========================
// PROSES PINJAM
// ==========================
if (isset($_POST['submit'])) {

    $jumlah = $_POST['jumlah'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];

    // cek stok
    if ($jumlah > $alat['stok']) {
        echo "Jumlah melebihi stok!";
    } else {

        $query = "INSERT INTO peminjaman 
        (id_user, id_alat, tanggal_pinjam, tanggal_kembali, jumlah, status)
        VALUES 
        ('$id_user', '$id_alat', '$tgl_pinjam', '$tgl_kembali', '$jumlah', 'menunggu')";

        $result = mysqli_query($conn, $query);

        if ($result) {

            $_SESSION['success'] = "Data peminjaman berhasil dikirim!";

            header("Location: alat.php"); // 🔥 SUDAH BENAR
            exit;

        } else {
            echo "Gagal: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Peminjaman</title>

    <style>

    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #835fa8, #8e44ad);
    }

    .box {
        width: 420px;
        background: white;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    }

    h2 {
        text-align: center;
        margin-bottom: 15px;
        font-size: 20px;
    }

    label {
        font-size: 13px;
        font-weight: 600;
    }

    input {
        width: 100%;
        padding: 9px;
        margin-top: 4px;
        margin-bottom: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 13px;
        outline: none;
    }

    input:focus {
        border-color: #8e44ad;
        box-shadow: 0 0 4px rgba(142, 68, 173, 0.4);
    }

    input[readonly] {
        background: #f3f3f3;
    }

    button {
        width: 100%;
        padding: 10px;
        background: #6a11cb;
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 14px;
        transition: 0.2s;
    }

    button:hover {
        background: #5710a6;
    }

    </style>
</head>
<body>

<div class="box">

    <h2>📋 Form Peminjaman</h2>

    <form method="POST">

        <label>Nama User</label>
        <input type="text" name="nama_user" value="<?php echo $u['nama']; ?>">

        <label>Nama Alat</label>
        <input type="text" value="<?php echo $alat['nama_alat']; ?>" readonly>

        <label>Stok Tersedia</label>
        <input type="text" value="<?php echo $alat['stok']; ?>" readonly>

        <label>Jumlah Pinjam</label>
        <input type="number" name="jumlah" min="1" max="<?php echo $alat['stok']; ?>" required>

        <label>Tanggal Pinjam</label>
        <input type="date" name="tgl_pinjam" required>

        <label>Tanggal Kembali</label>
        <input type="date" name="tgl_kembali" required>

        <label>Harga Sewa</label>
        <input type="text" value="Rp <?php echo number_format($alat['harga'],0,',','.'); ?>" readonly>

        <button type="submit" name="submit">Kirim Peminjaman</button>

    </form>

</div>

</body>
</html>