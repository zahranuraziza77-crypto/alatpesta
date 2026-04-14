<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['simpan'])) {

    $nama_alat = $_POST['nama_alat'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];

    // upload gambar
    $nama_file = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    $ext = pathinfo($nama_file, PATHINFO_EXTENSION);
    $nama_baru = time() . '_' . uniqid() . '.' . $ext;

    move_uploaded_file($tmp, "../upload/" . $nama_baru);

    mysqli_query($conn, "
        INSERT INTO alat (nama_alat, stok, id_kategori, gambar)
        VALUES ('$nama_alat', '$stok', '$kategori', '$nama_baru')
    ");

    header("Location: alat.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alat</title>

    <style>
        body {
            font-family: 'Segoe UI';
            background: #f4f6fb;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #6a11cb;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>➕ Tambah Alat</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="nama_alat" placeholder="Nama Alat" required>

        <input type="number" name="stok" placeholder="Stok" required>

        <select name="kategori" required>
            <option value="">Pilih Kategori</option>
            <?php
            $kat = mysqli_query($conn, "SELECT * FROM kategori");
            while ($k = mysqli_fetch_assoc($kat)) {
                echo "<option value='{$k['id']}'>{$k['nama_kategori']}</option>";
            }
            ?>
        </select>

        <input type="file" name="gambar" accept="image/*" required>

        <button type="submit" name="simpan">Simpan</button>

    </form>
</div>

</body>
</html>