<?php
include "koneksi.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);
    $judul_buku = trim($_POST['judul_buku']);
    $tgl_pinjam = trim($_POST['tgl_pinjam']);
    $tgl_kembali = trim($_POST['tgl_kembali']);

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
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Formulir Peminjaman Perpustakaan Kota Madiun</h2>
    <?php if ($error) { echo "<div class='error'>" . htmlspecialchars($error) . "</div>"; } ?>
    <div class="card">
    <form action="index.php" method="post">
        <table class="form">
            <tr><td>Nama</td><td><input type="text" name="nama" value="" required></td></tr>
            <tr><td>Alamat</td><td><textarea name="alamat" required></textarea></td></tr>
            <tr><td>No HP</td><td><input type="text" name="no_hp" value="" required></td></tr>
            <tr><td>Judul Buku</td><td><input type="text" name="judul_buku" value="" required></td></tr>
            <tr><td>Tanggal Pinjam</td><td><input type="date" name="tgl_pinjam" value="" required></td></tr>
            <tr><td>Tanggal Kembali</td><td><input type="date" name="tgl_kembali" value="" required></td></tr>
            <tr><td></td><td><input type="submit" value="Simpan"></td></tr>
        </table>
    </form>
    </div>

    <h2>Data Peminjaman Perpustakaan Kota Madiun</h2>
    <div class="card table-wrap">
    <table class="data">
        <tr>
            <th>No</th><th>Nama</th><th>Alamat</th><th>No HP</th><th>Judul Buku</th><th>Tanggal Pinjam</th><th>Tanggal Kembali</th><th>Opsi</th>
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
            <td><?php echo htmlspecialchars($d['tgl_pinjam']); ?></td>
            <td><?php echo htmlspecialchars($d['tgl_kembali']); ?></td>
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