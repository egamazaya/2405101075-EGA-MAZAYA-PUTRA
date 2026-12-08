<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menampilkan Data dari Database dengan PHP</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

    <div class="judul">
        <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
        <h2>Menampilkan data dari database</h2>
        <h3>www.unipma.ac.id</h3>
    </div>

    <br/>
    <br/>

    <h3>Data Mahasiswa</h3>

    <table border="1" class="table">
        <tr>
            <th>NPM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kelas</th>
        </tr>

        <?php
        $query_mysql = mysqli_query($conn, "SELECT * FROM mahasiswa")
            or die("Query gagal: " . mysqli_error($conn));

        while ($data = mysqli_fetch_array($query_mysql)) {
        ?>
        <tr>
            <td><?php echo $data['npm']; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td><?php echo $data['kelas']; ?></td>
        </tr>
        <?php } ?>

    </table>

</body>
</html>