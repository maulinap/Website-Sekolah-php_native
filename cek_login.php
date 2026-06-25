<?php 
session_start();
include 'db.php'; // Pastikan koneksi ke database benar

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Hash password dengan MD5

    // Cek ke database
    $query = "SELECT * FROM admin WHERE username = ? AND password = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        $_SESSION['username'] = $data['username'];
        $_SESSION['hak_akses'] = $data['hak_akses']; // Simpan hak akses dalam sesi
        $_SESSION['status'] = "login";

        // Redirect sesuai hak akses
        header("Location: admin/admin.php");
        exit;
    } else {
        header("Location: index.php?pesan=gagal");
        exit;
    }

    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
}
?>
