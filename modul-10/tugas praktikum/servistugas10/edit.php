<?php
include "koneksi.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama']);
    $no_hp = trim($_POST['no_hp']);
    $plat_nomor = trim($_POST['plat_nomor']);
    $jenis_motor = trim($_POST['jenis_motor']);
    $keluhan = trim($_POST['keluhan']);
    $tgl_servis = trim($_POST['tgl_servis']);

    $stmt = mysqli_prepare($conn, "UPDATE servis SET nama = ?, no_hp = ?, plat_nomor = ?, jenis_motor = ?, keluhan = ?, tgl_servis = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssssssi", $nama, $no_hp, $plat_nomor, $jenis_motor, $keluhan, $tgl_servis, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengubah: " . mysqli_error($conn);
    }
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM servis WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$d = mysqli_fetch_array(mysqli_stmt_get_result($stmt));

if (!$d) {
    die("Data tidak ditemukan. <a href='index.php'>Kembali</a>");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Service Motor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Data</h2>
    <?php if ($error) { echo "<div class='error'>" . htmlspecialchars($error) . "</div>"; } ?>
    <div class="card">
    <form action="edit.php?id=<?php echo $id; ?>" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <table class="form">
            <tr><td>Nama</td><td><input type="text" name="nama" value="<?php echo htmlspecialchars($d['nama']); ?>" required></td></tr>
            <tr><td>No HP</td><td><input type="text" name="no_hp" value="<?php echo htmlspecialchars($d['no_hp']); ?>" required></td></tr>
            <tr><td>Plat Nomor</td><td><input type="text" name="plat_nomor" value="<?php echo htmlspecialchars($d['plat_nomor']); ?>" required></td></tr>
            <tr><td>Jenis Motor</td><td><input type="text" name="jenis_motor" value="<?php echo htmlspecialchars($d['jenis_motor']); ?>" required></td></tr>
            <tr><td>Keluhan</td><td><textarea name="keluhan" required><?php echo htmlspecialchars($d['keluhan']); ?></textarea></td></tr>
            <tr><td>Tanggal Service</td><td><input type="date" name="tgl_servis" value="<?php echo htmlspecialchars($d['tgl_servis']); ?>" required></td></tr>
            <tr><td></td><td><input type="submit" value="Update"> <a class="btn-batal" href="index.php">Batal</a></td></tr>
        </table>
    </form>
    </div>
</div>
</body>
</html>