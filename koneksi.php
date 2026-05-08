<?php
$host = "localhost";
$user = "user20236002";
$pass = "XFCsVA";
$db   = "user20236002";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>