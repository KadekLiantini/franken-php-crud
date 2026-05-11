<?php
$koneksi = mysqli_connect(
    "host.docker.internal",
    "root",
    "",
    "akademik"
);

// Check connection
if (!$koneksi) {
    die("Koneksi Database Gagal : " . mysqli_connect_error());
}
?>