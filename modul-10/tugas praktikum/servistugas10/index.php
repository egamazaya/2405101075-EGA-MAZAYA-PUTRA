<?php
include "koneksi.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $no_hp = trim($_POST['no_hp']);
    $plat_nomor = trim($_POST['plat_nomor']);
    $jenis_motor = trim($_POST['jenis_motor']);
    $keluhan = trim($_POST['keluhan']);
    $tgl_servis = trim($_POST['tgl_servis']);

    $stmt = mysqli_prepare($conn, "INSERT INTO servis (nama, no_hp, plat_nomor, jenis_motor, keluhan, tgl_servis) VALUES (?, ?, ?, ?, ?, ?)");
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
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Formulir Service Motor</h2>
    <?php if ($error) { echo "<div class='error'>" . htmlspecialchars($error) . "</div>"; } ?>
    <div class="card">
    <form action="index.php" method="post">
        <table class="form">
            <tr><td>Nama</td><td><input type="text" name="nama" value="" required></td></tr>
            <tr><td>No HP</td><td><input type="text" name="no_hp" value="" required></td></tr>
            <tr><td>Plat Nomor</td><td><input type="text" name="plat_nomor" value="" required></td></tr>
            <tr><td>Jenis Motor</td><td><input type="text" name="jenis_motor" value="" required></td></tr>
            <tr><td>Keluhan</td><td><textarea name="keluhan" required></textarea></td></tr>
            <tr><td>Tanggal Service</td><td><input type="date" name="tgl_servis" value="" required></td></tr>
            <tr><td></td><td><input type="submit" value="Simpan"></td></tr>
        </table>
    </form>
    </div>

    <h2>Data Service Motor</h2>
    <div class="card table-wrap">
    <table class="data">
        <tr>
            <th>No</th><th>Nama</th><th>No HP</th><th>Plat Nomor</th><th>Jenis Motor</th><th>Keluhan</th><th>Tanggal Service</th><th>Opsi</th>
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
            <td><?php echo htmlspecialchars($d['tgl_servis']); ?></td>
            <td>
                <a class="btn btn-edit" href="edit.php?id=<?php echo $d['id']; ?>">Edit</a>
                <a class="btn btn-hapus" href="hapus.php?id=<?php echo $d['id']; ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>
</div>
</body>
</html>