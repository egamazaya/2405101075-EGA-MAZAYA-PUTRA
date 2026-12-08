<?php
include "koneksi.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama']);
    $umur = (int) $_POST['umur'];
    $jenis_kelamin = trim($_POST['jenis_kelamin']);
    $alamat = trim($_POST['alamat']);
    $keluhan = trim($_POST['keluhan']);
    $poli = trim($_POST['poli']);
    $tgl_periksa = trim($_POST['tgl_periksa']);

    $stmt = mysqli_prepare($conn, "UPDATE pasien SET nama = ?, umur = ?, jenis_kelamin = ?, alamat = ?, keluhan = ?, poli = ?, tgl_periksa = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "sisssssi", $nama, $umur, $jenis_kelamin, $alamat, $keluhan, $poli, $tgl_periksa, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengubah: " . mysqli_error($conn);
    }
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM pasien WHERE id = ?");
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
    <title>Edit Data Pasien Klinik Sehat</title>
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
            <tr><td>Nama Pasien</td><td><input type="text" name="nama" value="<?php echo htmlspecialchars($d['nama']); ?>" required></td></tr>
            <tr><td>Umur</td><td><input type="number" name="umur" value="<?php echo htmlspecialchars($d['umur']); ?>" required></td></tr>
            <tr><td>Jenis Kelamin</td><td><input type="radio" name="jenis_kelamin" value="Laki-laki" required <?php if (strcasecmp($d['jenis_kelamin'], 'Laki-laki') == 0) echo 'checked'; ?>> Laki-laki
                    <input type="radio" name="jenis_kelamin" value="Perempuan" <?php if (strcasecmp($d['jenis_kelamin'], 'Perempuan') == 0) echo 'checked'; ?>> Perempuan</td></tr>
            <tr><td>Alamat</td><td><textarea name="alamat" required><?php echo htmlspecialchars($d['alamat']); ?></textarea></td></tr>
            <tr><td>Keluhan</td><td><textarea name="keluhan" required><?php echo htmlspecialchars($d['keluhan']); ?></textarea></td></tr>
            <tr><td>Poli</td><td><select name="poli">
                            <option <?php if (strcasecmp($d['poli'], 'Umum') == 0) echo 'selected'; ?>>Umum</option>
                            <option <?php if (strcasecmp($d['poli'], 'Gigi') == 0) echo 'selected'; ?>>Gigi</option>
                            <option <?php if (strcasecmp($d['poli'], 'Anak') == 0) echo 'selected'; ?>>Anak</option>
                            <option <?php if (strcasecmp($d['poli'], 'Kandungan') == 0) echo 'selected'; ?>>Kandungan</option>
                        </select></td></tr>
            <tr><td>Tanggal Periksa</td><td><input type="date" name="tgl_periksa" value="<?php echo htmlspecialchars($d['tgl_periksa']); ?>" required></td></tr>
            <tr><td></td><td><input type="submit" value="Update"> <a class="btn-batal" href="index.php">Batal</a></td></tr>
        </table>
    </form>
    </div>
</div>
</body>
</html>