<?php
$host = "localhost";
$user = "root";
$pass = "";

$koneksi = mysqli_connect($host, $user, $pass);

if (!$koneksi) {
    echo "Koneksi gagal: " . mysqli_connect_error();
} else {
    echo "Koneksi berhasil!";
    // Check if db exists
    $result = mysqli_query($koneksi, "SHOW DATABASES LIKE 'websitebk_skend'");
    if (mysqli_num_rows($result) > 0) {
        echo " Database exists.";
    } else {
        echo " Database does not exist.";
        // Create it
        if (mysqli_query($koneksi, "CREATE DATABASE websitebk_skend")) {
            echo " Database created.";
        } else {
            echo " Failed to create database: " . mysqli_error($koneksi);
        }
    }
    mysqli_close($koneksi);
}
?>
