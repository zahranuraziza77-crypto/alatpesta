<?php
session_start();
include '../config/koneksi.php';

$data = mysqli_query($conn, "
SELECT peminjaman.*, user.nama, alat.nama_alat
FROM peminjaman
JOIN user ON peminjaman.id_user = user.id
JOIN alat ON peminjaman.id_alat = alat.id
ORDER BY peminjaman.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran</title>

    <style>
        body { font-family: 'Segoe UI'; background:#f4f6fb; margin:0; }

        .container { margin-left:250px; padding:25px; }

        table {
            width:100%;
            background:white;
            border-collapse:collapse;
            border-radius:10px;
            overflow:hidden;
        }

        th {
            background:#6a11cb;
            color:white;
            padding:10px;
        }

        td { padding:10px; text-align:center; }

        .btn {
            background:green;
            color:white;
            padding:6px 10px;
            border:none;
            border-radius:8px;
            cursor:pointer;
        }

        select {
            padding:5px;
            border-radius:6px;
        }

        .qris {
            display:none;
            margin-top:10px;
        }

        .lunas { color:green; font-weight:bold; }
        .belum { color:red; font-weight:bold; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="container">

<h2>💰 Pembayaran</h2>

<table>
<tr>
    <th>Nama</th>
    <th>Alat</th>
    <th>Denda</th>
    <th>Metode</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>

<tr>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['nama_alat']; ?></td>
    <td>Rp <?= number_format($row['denda'],0,',','.'); ?></td>

    <td>
        <?php if ($row['metode_bayar']) echo strtoupper($row['metode_bayar']); else echo "-"; ?>
    </td>

    <td>
        <?php if ($row['status_bayar']=='lunas') { ?>
            <span class="lunas">LUNAS</span>
        <?php } else { ?>
            <span class="belum">BELUM BAYAR</span>
        <?php } ?>
    </td>

    <td>

    <?php if ($row['status_bayar']=='belum_bayar') { ?>

        <form method="POST" action="proses_pembayaran.php">

            <input type="hidden" name="id" value="<?= $row['id']; ?>">

            <select name="metode" class="metode">
                <option value="">Pilih</option>
                <option value="cash">Cash</option>
                <option value="qris">QRIS</option>
            </select>

            <div class="qris">
                <img src="qris.png" width="120">
            </div>

            <br>
            <button class="btn">Bayar</button>

        </form>

    <?php } else { ?>
        ✔
    <?php } ?>

    </td>
</tr>

<?php } ?>

</table>

</div>

<script>
document.querySelectorAll(".metode").forEach(sel=>{
    sel.addEventListener("change", function(){
        let q = this.parentElement.querySelector(".qris");
        q.style.display = (this.value=="qris") ? "block" : "none";
    });
});
</script>

</body>
</html>