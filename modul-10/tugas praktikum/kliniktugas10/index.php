<?php
include "koneksi.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $umur = (int) $_POST['umur'];
    $jenis_kelamin = trim($_POST['jenis_kelamin']);
    $alamat = trim($_POST['alamat']);
    $keluhan = trim($_POST['keluhan']);
    $poli = trim($_POST['poli']);
    $tgl_periksa = trim($_POST['tgl_periksa']);

    $stmt = mysqli_prepare($conn, "INSERT INTO pasien (nama, umur, jenis_kelamin, alamat, keluhan, poli, tgl_periksa) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sisssss", $nama, $umur, $jenis_kelamin, $alamat, $keluhan, $poli, $tgl_periksa);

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
    <title>Data Pasien Klinik Sehat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Formulir Pendaftaran Pasien Klinik Sehat</h2>
    <?php if ($error) { echo "<div class='error'>" . htmlspecialchars($error) . "</div>"; } ?>
    <div class="card">
    <form action="index.php" method="post">
        <table class="form">
            <tr><td>Nama Pasien</td><td><input type="text" name="nama" value="" required></td></tr>
            <tr><td>Umur</td><td><input type="number" name="umur" value="" required></td></tr>
            <tr><td>Jenis Kelamin</td><td><input type="radio" name="jenis_kelamin" value="Laki-laki" required > Laki-laki
                    <input type="radio" name="jenis_kelamin" value="Perempuan" > Perempuan</td></tr>
            <tr><td>Alamat</td><td><textarea name="alamat" required></textarea></td></tr>
            <tr><td>Keluhan</td><td><textarea name="keluhan" required></textarea></td></tr>
            <tr><td>Poli</td><td><select name="poli">
                            <option>Umum</option>
                            <option>Gigi</option>
                            <option>Anak</option>
                            <option>Kandungan</option>
                        </select></td></tr>
            <tr><td>Tanggal Periksa</td><td><input type="date" name="tgl_periksa" value="" required></td></tr>
            <tr><td></td><td><input type="submit" value="Simpan"></td></tr>
        </table>
    </form>
    </div>

    <h2>Data Pasien Klinik Sehat</h2>
    <div class="card table-wrap">
    <table class="data">
        <tr>
            <th>No</th><th>Nama Pasien</th><th>Umur</th><th>Jenis Kelamin</th><th>Alamat</th><th>Keluhan</th><th>Poli</th><th>Tanggal Periksa</th><th>Opsi</th>
        </tr>
        <?php
        $no = 1;
        $q = mysqli_query($conn, "SELECT * FROM pasien");
        while ($d = mysqli_fetch_array($q)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($d['nama']); ?></td>
            <td><?php echo htmlspecialchars($d['umur']); ?></td>
            <td><?php echo htmlspecialchars($d['jenis_kelamin']); ?></td>
            <td><?php echo htmlspecialchars($d['alamat']); ?></td>
            <td><?php echo htmlspecialchars($d['keluhan']); ?></td>
            <td><?php echo htmlspecialchars($d['poli']); ?></td>
            <td><?php echo htmlspecialchars($d['tgl_periksa']); ?></td>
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