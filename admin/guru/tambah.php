<?php
session_start();
include '../../config/koneksi.php'; // Load koneksi database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $email = $_POST['email'];
    $aktif_mengajar = $_POST['aktif_mengajar'];
    $instansi = $_POST['instansi'];
    $foto = ""; // Default kosong jika tidak ada upload

    // Proses upload foto jika ada
    if (!empty($_FILES['foto']['name'])) {
        $foto = basename($_FILES['foto']['name']);
        $upload_dir = "../../admin/uploads/"; // Path folder uploads
        $target = $upload_dir . $foto;

        // Pastikan folder uploads/ ada
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Coba upload file
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
            // Foto berhasil diunggah
        } else {
            echo "<script>alert('Gagal mengunggah gambar.');</script>";
            $foto = ""; // Kosongkan jika gagal upload
        }
    }

    // Query untuk menambahkan data ke tabel guru
    $query = "INSERT INTO guru (nama, tanggal_lahir, email, aktif_mengajar, instansi, foto) VALUES ('$nama', '$tanggal_lahir','$email', '$aktif_mengajar', '$instansi', '$foto')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data guru berhasil ditambahkan!'); window.location='/navbar/admin/admin.php?page=guru';</script>";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Guru</title>
</head>
<body>
    <h2>Tambah Data Guru</h2>
    <form method="post" action="" enctype="multipart/form-data">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br>

        <label>Tanggal Lahir:</label><br>
        <input type="text" name="tanggal_lahir" required><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br>

        <label>Aktif Mengajar:</label><br>
        <input type="text" name="aktif_mengajar" required><br>

        <label>Instansi:</label><br>
        <input type="text" name="instansi" required><br>

        <label>Foto:</label><br>
        <input type="file" name="foto"><br><br>

        <input type="submit" value="Tambah Guru">
    </form>
</body>
</html>
