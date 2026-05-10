<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "praktikum_login";

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Jangan tulis apapun lagi di bawah ini untuk tes
?>