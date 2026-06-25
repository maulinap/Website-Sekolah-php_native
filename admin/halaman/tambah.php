<?php
session_start();
include '../../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Hash password dengan MD5
    $nama_lengkap = $_POST['nama_lengkap'];
    $jabatan = $_POST['jabatan'];
    $hak_akses = $_POST['hak_akses'];

    // Query untuk menambahkan data ke tabel admin
    $query = "INSERT INTO admin (username, password, nama_lengkap, jabatan, hak_akses) 
              VALUES ('$username', '$password', '$nama_lengkap', '$jabatan', '$hak_akses')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data admin berhasil ditambahkan!'); window.location='/navbar/admin/admin.php?page=data';</script>";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
    
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Admin</title>
</head>
<body>
    <h2>Tambah Data Admin</h2>
    <form method="post" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br>

        <label>Password:</label><br>
        <input type="text" name="password" required><br>
        
        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama_lengkap" required><br>
        
        <label>Jabatan:</label><br>
        <input type="text" name="jabatan" required><br>
        
        <label>Hak Akses:</label><br>
        <select name="hak_akses" required>
            <option value="Operator">Operator</option>
            <option value="Admin">Admin</option>
        </select><br><br>
        
        <input type="submit" value="Tambah">
    </form>
</body>
</html>
