<?php
$conn = mysqli_connect("localhost", "root", "", "servicesmotor");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>