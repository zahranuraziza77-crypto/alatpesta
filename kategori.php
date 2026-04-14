<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kategori</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6fb;
        }

        .content {
            margin-left: 250px;
            padding: 25px;
            padding-left: 45px;
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, #6a11cb, #8e44ad);
            color: white;
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 20px;
        }

        /* GRID */
        .kategori-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        /* CARD */
        .kategori-card {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 180px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        /* HOVER (TAPI TIDAK BISA DIKLIK) */
        .kategori-card:hover {
            transform: scale(1.05);
        }

        .kategori-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* OVERLAY */
        .overlay {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 15px;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            color: white;
        }

        .overlay h3 {
            margin: 0;
        }

        /* RESPONSIVE */
        @media(max-width: 900px){
            .kategori-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px){
            .kategori-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="header">
        <h2>📦 Kategori Alat Pesta</h2>
        <p>Pilihan kategori alat untuk kebutuhan acara Anda</p>
    </div>

    <div class="kategori-container">

        <div class="kategori-card">
            <img src="../gambar/tenda.jpg">
            <div class="overlay">
                <h3>🎪 Tenda</h3>
            </div>
        </div>

        <div class="kategori-card">
            <img src="../gambar/kursi.jpg">
            <div class="overlay">
                <h3>🪑 Kursi</h3>
            </div>
        </div>

        <div class="kategori-card">
            <img src="../gambar/meja.jpg">
            <div class="overlay">
                <h3>🍽️ Meja</h3>
            </div>
        </div>

        <div class="kategori-card">
            <img src="../gambar/sound.jpg">
            <div class="overlay">
                <h3>🔊 Sound System</h3>
            </div>
        </div>

        <div class="kategori-card">
            <img src="../gambar/dekorasi.jpg">
            <div class="overlay">
                <h3>🎉 Dekorasi</h3>
            </div>
        </div>

        <div class="kategori-card">
            <img src="../gambar/panggung.jpg">
            <div class="overlay">
                <h3>🎭 Panggung</h3>
            </div>
        </div>

    </div>

</div>

</body>
</html>