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
    <title>Dashboard</title>

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fb;
        }

        /* CONTENT */
        .content {
            margin-left: 250px;
            padding: 25px;
            padding-left: 45px;
        }

        /* HEADER */
        .header {
            background: linear-gradient(to right, #6a11cb, #8e44ad);
            color: white;
            padding: 20px;
            border-radius: 15px;
        }

        .header h2 {
            margin: 0;
        }

        /* CARD */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card i {
            font-size: 30px;
            margin-bottom: 10px;
            color: #6a11cb;
        }

        /* VIDEO */
        .video-box {
            margin-top: 25px;
            background: white;
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .video-box video {
            width: 100%;
            border-radius: 10px;
        }

        /* WELCOME TEXT */
        .welcome {
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <!-- HEADER -->
    <div class="header">
        <h2>Halo, <?php echo $_SESSION['nama']; ?> 👋</h2>
        <div class="welcome">Selamat datang di sistem peminjaman alat pesta</div>
    </div>

    <!-- CARDS -->
    <div class="cards">

        <div class="card">
            <i class="fas fa-tags"></i>
            <h3>Kategori</h3>
            <p>Atur kategori alat</p>
        </div>

        <div class="card">
            <i class="fas fa-box"></i>
            <h3>Data Alat</h3>
            <p>Kelola semua alat pesta</p>
        </div>

        <div class="card">
            <i class="fas fa-handshake"></i>
            <h3>Peminjaman</h3>
            <p>Data peminjaman</p>
        </div>

        <div class="card">
            <i class="fas fa-undo"></i>
            <h3>Pengembalian</h3>
            <p>Kelola pengembalian</p>
        </div>

    </div>

    <!-- VIDEO -->
    <div class="video-box">
        <h3>🎥 Video Aplikasi</h3>
        <video controls autoplay muted loop>
            <source src="../upload/vidio.mp4" type="video/mp4">
            Browser tidak mendukung video.
        </video>
    </div>

</div>

</body>
</html>