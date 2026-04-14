<div class="sidebar">
    <h2 class="logo">Alat Pesta</h2>

    <ul>
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="kategori.php"><i class="fas fa-tags"></i> Kategori</a></li>
        <li><a href="alat.php"><i class="fas fa-box"></i> Data Alat</a></li>
        <li><a href="peminjaman.php"><i class="fas fa-handshake"></i> Peminjaman</a></li>
        <li><a href="pengembalian.php"><i class="fas fa-undo"></i> Pengembalian</a></li>
        <li><a href="laporan.php"><i class="fas fa-file-alt"></i> Laporan</a></li>
        <li><a href="log_aktivitas.php"><i class="fas fa-file-alt"></i> Log Aktivitas</a></li>
        <li><a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- FONT AWESOME (ICON) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
}

/* SIDEBAR */
.sidebar {
    width: 230px;
    height: 100vh;
    background: linear-gradient(180deg, #6a11cb, #2575fc);
    position: fixed;
    padding: 20px;
    color: white;
    box-shadow: 5px 0 15px rgba(0,0,0,0.2);
}

/* LOGO */
.logo {
    text-align: center;
    margin-bottom: 30px;
    font-weight: bold;
}

/* MENU */
.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li {
    margin: 15px 0;
}

/* LINK */
.sidebar ul li a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    text-decoration: none;
    padding: 12px;
    border-radius: 10px;
    transition: 0.3s;
}

/* HOVER */
.sidebar ul li a:hover {
    background: rgba(255,255,255,0.2);
    transform: translateX(5px);
}

/* ICON */
.sidebar i {
    width: 20px;
}
</style>