<?php
include "koneksi.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = trim($_POST['nama']);
    $alamat      = trim($_POST['alamat']);
    $no_hp       = trim($_POST['no_hp']);
    $judul_buku  = trim($_POST['judul_buku']);
    $tgl_pinjam  = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];

    $stmt = mysqli_prepare($conn, "INSERT INTO anggota (nama, alamat, no_hp, judul_buku, tgl_pinjam, tgl_kembali) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $nama, $alamat, $no_hp, $judul_buku, $tgl_pinjam, $tgl_kembali);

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
    <title>Data Peminjaman Perpustakaan Kota Madiun</title>
</head>
<body>
    <h2>Formulir Peminjaman Perpustakaan Kota Madiun</h2>
    <?php if ($error) { echo "<p style='color:red'>" . htmlspecialchars($error) . "</p>"; } ?>
    <form action="index.php" method="post">
        <table>
            <tr><td>Nama</td><td><input type="text" name="nama" required></td></tr>
            <tr><td>Alamat</td><td><textarea name="alamat" required></textarea></td></tr>
            <tr><td>No HP</td><td><input type="text" name="no_hp" required></td></tr>
            <tr><td>Judul Buku</td><td><input type="text" name="judul_buku" required></td></tr>
            <tr><td>Tanggal Pinjam</td><td><input type="date" name="tgl_pinjam" required></td></tr>
            <tr><td>Tanggal Kembali</td><td><input type="date" name="tgl_kembali" required></td></tr>
            <tr><td></td><td><input type="submit" value="Simpan"></td></tr>
        </table>
    </form>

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