<?php
session_start();
include '../../config/koneksi.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

// Periksa parameter yang diterima
$id = isset($_GET['id']) ? $_GET['id'] : null;
$data = null;

if ($id) {
    $sql = "SELECT * FROM admin WHERE id = $id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        die("Data tidak ditemukan.");
    }
} else {
    die("ID tidak ditemukan.");
}

// Proses update data jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $jabatan = $_POST['jabatan'];
    $hak_akses = $_POST['hak_akses'];

    $update_sql = "UPDATE admin SET username='$username', nama_lengkap='$nama_lengkap', jabatan='$jabatan', hak_akses='$hak_akses' WHERE id=$id";
    
    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='/navbar/admin/admin.php?page=data';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin</title>
</head>
<body>
    <h2>Edit Admin</h2>
    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" value="<?= $data['username'] ?>" required><br>
        <label>Nama Lengkap:</label>
        <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>" required><br>
        <label>Jabatan:</label>
        <input type="text" name="jabatan" value="<?= $data['jabatan'] ?>" required><br>
        <label>Hak Akses:</label>
        <input type="text" name="hak_akses" value="<?= $data['hak_akses'] ?>" required><br>
        
        <button type="submit">Simpan Perubahan</button>
        <a href="/navbar/admin/admin.php?page=data">Batal</a>
    </form>
</body>
</html>

<?php $conn->close(); ?>
