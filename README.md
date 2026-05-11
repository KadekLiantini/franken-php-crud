1. buat file Dockerfile di folder yang berisi 
    FROM dunglas/frankenphp:php8.2
    RUN docker-php-ext-install mysqli

2. Update koneksi.php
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

3. install mysqli di cmd
    docker build -t frankenphp-mysqli .

4. run di cmd
    docker run --rm -p 8000:80 -v "D:/1. kuliah/semester 2/Pemrograman Web/jobsheet8-9/franken-php-crud:/app/public" -e SERVER_NAME=:80 frankenphp-mysqli