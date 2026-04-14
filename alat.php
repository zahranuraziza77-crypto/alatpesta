<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// FILTER KATEGORI
if (isset($_GET['kategori']) && $_GET['kategori'] != "") {

    $kategori = $_GET['kategori'];

    $query = "
        SELECT alat.*, kategori.nama_kategori 
        FROM alat 
        JOIN kategori ON alat.id_kategori = kategori.id
        WHERE kategori.nama_kategori = '$kategori'
    ";

} else {

    $query = "
        SELECT alat.*, kategori.nama_kategori 
        FROM alat 
        JOIN kategori ON alat.id_kategori = kategori.id
    ";
}

$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Alat</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI';
            background: #f4f6fb;
        }

        .content {
            margin-left: 280px;
            padding: 25px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .card-body {
            padding: 15px;
        }

        .kategori {
            font-size: 12px;
            color: gray;
            margin-bottom: 5px;
        }

        .btn {
            display: block;
            text-align: center;
            background: #6a11cb;
            color: white;
            padding: 10px;
            border-radius: 10px;
            text-decoration: none;
            margin-top: 10px;
        }

        .btn:hover {
            opacity: 0.9;
        }

        @media(max-width: 900px){
            .container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px){
            .container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <h2>📦 Data Alat Pesta</h2>

    <div class="container">

        <?php if (mysqli_num_rows($data) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($data)) { ?>

                <div class="card">
                    <img src="../gambar/<?php echo $row['gambar']; ?>">

                    <div class="card-body">

                        <div class="kategori">
                            <i class="fas fa-tags"></i>
                            <?php echo $row['nama_kategori']; ?>
                        </div>

                        <h3><?php echo $row['nama_alat']; ?></h3>

                        <p><b>Stok:</b> <?php echo $row['stok']; ?></p>

                        <?php if ($row['stok'] > 0) { ?>
                            <span style="color: green; font-weight: bold;">✔ Tersedia</span>
                        <?php } else { ?>
                            <span style="color: red; font-weight: bold;">✖ Habis</span>
                        <?php } ?>

                        <a href="form_peminjaman.php?id=<?php echo $row['id']; ?>" class="btn">
                            <i class="fas fa-cart-plus"></i> Pinjam
                        </a>

                    </div>
                </div>

            <?php } ?>

        <?php } else { ?>
            <p>Tidak ada data alat.</p>
        <?php } ?>

    </div>

</div>

</body>
</html>