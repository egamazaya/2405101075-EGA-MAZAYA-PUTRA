<?php
$conn = mysqli_connect("localhost", "root", "", "kliniksehat");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>