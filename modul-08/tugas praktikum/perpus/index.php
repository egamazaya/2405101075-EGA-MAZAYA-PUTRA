<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman Perpustakaan</title>
</head>
<body>
    <h2>Data Peminjaman Perpustakaan Kota Madiun</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>No</th><th>Nama</th><th>Alamat</th><th>No HP</th>
            <th>Judul Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th>
        </tr>
        <?php
        $no = 1;
        $q = mysqli_query($conn, "SELECT * FROM anggota");
        while ($d = mysqli_fetch_array($q)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($d['nama']); ?></td>
            <td><?php echo htmlspecialchars($d['alamat']); ?></td>
            <td><?php echo htmlspecialchars($d['no_hp']); ?></td>
            <td><?php echo htmlspecialchars($d['judul_buku']); ?></td>
            <td><?php echo $d['tgl_pinjam']; ?></td>
            <td><?php echo $d['tgl_kembali']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>