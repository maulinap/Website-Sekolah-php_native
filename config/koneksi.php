
<?php
$servername = "localhost";
$username = "root";
$password = "2020Fika.";
$dbname = "yayasan_almansur";
$base_url = 'http://localhost/navbar/'; // Set Base Url Web
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Koneksi Gagal, Periksa Kembali Koneksi Anda: " . $conn->connect_error);
}