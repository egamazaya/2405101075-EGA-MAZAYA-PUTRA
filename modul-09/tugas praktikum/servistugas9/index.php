<?php
include "koneksi.php";

$tabel = "servis";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = trim($_POST['nama']);
    $no_hp       = trim($_POST['no_hp']);
    $plat_nomor  = trim($_POST['plat_nomor']);
    $jenis_motor = trim($_POST['jenis_motor']);
    $keluhan     = trim($_POST['keluhan']);
    $tgl_servis = $_POST['tgl_servis'];

    $stmt = mysqli_prepare($conn, "INSERT INTO $tabel (nama, no_hp, plat_nomor, jenis_motor, keluhan, tgl_servis) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $nama, $no_hp, $plat_nomor, $jenis_motor, $keluhan, $tgl_servis);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menyimpan: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Service Motor</title>
</head>
<body>
    <h2>Formulir Service Motor</h2>
    <?php if ($error) { echo "<p style='color:red'>" . htmlspecialchars($error) . "</p>"; } ?>
    <form action="index.php" method="post">
        <table>
            <tr><td>Nama</td><td><input type="text" name="nama" required></td></tr>
            <tr><td>No HP</td><td><input type="text" name="no_hp" required></td></tr>
            <tr><td>Plat Nomor</td><td><input type="text" name="plat_nomor" required></td></tr>
            <tr><td>Jenis Motor</td><td><input type="text" name="jenis_motor" required></td></tr>
            <tr><td>Keluhan</td><td><textarea name="keluhan" required></textarea></td></tr>
            <tr><td>Tanggal Service</td><td><input type="date" name="tgl_servis" required></td></tr>
            <tr><td></td><td><input type="submit" value="Simpan"></td></tr>
        </table>
    </form>

    <h2>Data Service Motor</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>No</th><th>Nama</th><th>No HP</th><th>Plat Nomor</th>
            <th>Jenis Motor</th><th>Keluhan</th><th>Tgl Service</th>
        </tr>
        <?php
        $no = 1;
        $q = mysqli_query($conn, "SELECT * FROM $tabel");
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