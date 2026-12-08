<?php
include "koneksi.php";

// Proses simpan saat form disubmit
if (isset($_POST['simpan'])) {
    $npm    = $_POST['npm'];
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $kelas  = $_POST['kelas'];

    $hasil = mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama', alamat='$alamat', kelas='$kelas' WHERE npm='$npm'");

    if ($hasil) {
        header("Location: index.php?pesan=update");
        exit;
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

// Ambil data lama untuk ditampilkan di form
$npm   = $_GET['npm'];
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE npm='$npm'");
$data  = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h3>Edit Data</h3>
    <form method="post">
        <input type="hidden" name="npm" value="<?php echo $data['npm']; ?>">
        <table>
            <tr>
                <td>NPM</td>
                <td><input type="text" value="<?php echo $data['npm']; ?>" disabled></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?php echo $data['nama']; ?>"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $data['alamat']; ?>"></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><input type="text" name="kelas" value="<?php echo $data['kelas']; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="simpan" value="Simpan"></td>
            </tr>
        </table>
    </form>
</body>
</html>