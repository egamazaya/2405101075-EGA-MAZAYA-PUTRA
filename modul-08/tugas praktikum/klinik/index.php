<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pasien Klinik Sehat</title>
</head>
<body>
    <h2>Data Pasien Klinik Sehat</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>No</th><th>Nama</th><th>Umur</th><th>Jenis Kelamin</th>
            <th>Alamat</th><th>Keluhan</th><th>Poli</th><th>Tgl Periksa</th>
        </tr>
        <?php
        $no = 1;
        $q = mysqli_query($conn, "SELECT * FROM pasien");
        while ($d = mysqli_fetch_array($q)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($d['nama']); ?></td>
            <td><?php echo $d['umur']; ?></td>
            <td><?php echo $d['jenis_kelamin']; ?></td>
            <td><?php echo htmlspecialchars($d['alamat']); ?></td>
            <td><?php echo htmlspecialchars($d['keluhan']); ?></td>
            <td><?php echo $d['poli']; ?></td>
            <td><?php echo $d['tgl_periksa']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>