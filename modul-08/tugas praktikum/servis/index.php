<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Service Motor</title>
</head>
<body>
    <h2>Data Service Motor</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>No</th><th>Nama</th><th>No HP</th><th>Plat Nomor</th>
            <th>Jenis Motor</th><th>Keluhan</th><th>Tgl Service</th>
        </tr>
        <?php
        $no = 1;
        $q = mysqli_query($conn, "SELECT * FROM servis");
        while ($d = mysqli_fetch_array($q)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($d['nama']); ?></td>
            <td><?php echo htmlspecialchars($d['no_hp']); ?></td>
            <td><?php echo htmlspecialchars($d['plat_nomor']); ?></td>
            <td><?php echo htmlspecialchars($d['jenis_motor']); ?></td>
            <td><?php echo htmlspecialchars($d['keluhan']); ?></td>
            <td><?php echo $d['tgl_servis']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>