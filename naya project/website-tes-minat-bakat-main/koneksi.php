<?php
$host = "localhost";
$user = "root";
$pass = "root"; // Default Laragon MySQL root password
$db = "websitebk_skend"; // nama database yang tersedia

// First, try to connect without specifying the database to create it if needed
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS `$db`";
if (mysqli_query($conn, $sql)) {
    // Now connect to the specific database
    $koneksi = mysqli_connect($host, $user, $pass, $db);
    if (!$koneksi) {
        die("Koneksi ke database gagal: " . mysqli_connect_error());
    }
    // echo "Koneksi ke database berhasil!";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// Close the initial connection
mysqli_close($conn);
?>
