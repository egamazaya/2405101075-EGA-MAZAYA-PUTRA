<?php
include "koneksi.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);
    $judul_buku = trim($_POST['judul_buku']);
    $tgl_pinjam = trim($_POST['tgl_pinjam']);
    $tgl_kembali = trim($_POST['tgl_kembali']);

    $stmt = mysqli_prepare($conn, "UPDATE anggota SET nama = ?, alamat = ?, no_hp = ?, judul_buku = ?, tgl_pinjam = ?, tgl_kembali = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssssssi", $nama, $alamat, $no_hp, $judul_buku, $tgl_pinjam, $tgl_kembali, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengubah: " . mysqli_error($conn);
    }
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM anggota WHERE id = ?");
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
    <title>Edit Data Peminjaman Perpustakaan Kota Madiun</title>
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
            <tr><td>Alamat</td><td><textarea name="alamat" required><?php echo htmlspecialchars($d['alamat']); ?></textarea></td></tr>
            <tr><td>No HP</td><td><input type="text" name="no_hp" value="<?php echo htmlspecialchars($d['no_hp']); ?>" required></td></tr>
            <tr><td>Judul Buku</td><td><input type="text" name="judul_buku" value="<?php echo htmlspecialchars($d['judul_buku']); ?>" required></td></tr>
            <tr><td>Tanggal Pinjam</td><td><input type="date" name="tgl_pinjam" value="<?php echo htmlspecialchars($d['tgl_pinjam']); ?>" required></td></tr>
            <tr><td>Tanggal Kembali</td><td><input type="date" name="tgl_kembali" value="<?php echo htmlspecialchars($d['tgl_kembali']); ?>" required></td></tr>
            <tr><td></td><td><input type="submit" value="Update"> <a class="btn-batal" href="index.php">Batal</a></td></tr>
        </table>
    </form>
    </div>
</div>
</body>
</html>