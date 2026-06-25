<?php
session_start();
include '../../config/koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

// Ambil ID guru dari parameter
$id_guru = isset($_GET['id']) ? intval($_GET['id']) : null;
$data = null;

if ($id_guru) {
    $sql = "SELECT * FROM guru WHERE id_guru = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_guru);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        die("Data tidak ditemukan.");
    }
} else {
    die("ID tidak ditemukan.");
}

// Proses jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi input POST
    $nama = $_POST['nama'] ?? '';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
    $email = $_POST['email'] ?? '';
    $aktif_mengajar = $_POST['aktif_mengajar'] ?? '';
    $instansi = $_POST['instansi'] ?? '';
    $foto_lama = $data['foto'] ?? '';

    // Proses upload foto
    $foto_baru = $foto_lama;
    if (!empty($_FILES['foto']['name'])) {
        $foto = basename($_FILES['foto']['name']);
        $upload_dir = __DIR__ . "/uploads/";
        $target = $upload_dir . $foto;
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $file_ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_types)) {
            die("Format file tidak valid. Hanya JPG, JPEG, PNG, dan GIF.");
        }

        if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            die("Error saat upload: " . $_FILES['foto']['error']);
        }

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
            $foto_baru = $foto;
            if (!empty($foto_lama) && file_exists($upload_dir . $foto_lama)) {
                unlink($upload_dir . $foto_lama);
            }
        } else {
            die("Gagal mengunggah gambar.");
        }
    }

    // Query update
    $update_sql = "UPDATE guru SET nama=?, tanggal_lahir=?, email=?, aktif_mengajar=?, instansi=?, foto=? WHERE id_guru=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssssssi", $nama, $tanggal_lahir, $email, $aktif_mengajar, $instansi, $foto_baru, $id_guru);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='/navbar/admin/admin.php?page=guru';</script>";
        exit();
    } else {
        echo "Error saat memperbarui data: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Guru</title>
</head>
<body>
    <h2>Edit Guru</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Nama:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama'] ?? '') ?>" required><br>

        <label>Tanggal Lahir:</label>
        <input type="text" name="tanggal_lahir" value="<?= htmlspecialchars($data['tanggal_lahir'] ?? '') ?>" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($data['email'] ?? '') ?>" required><br>

        <label>Tahun Aktif:</label>
        <input type="text" name="aktif_mengajar" value="<?= htmlspecialchars($data['aktif_mengajar'] ?? '') ?>" required><br>

        <label>Instansi:</label>
        <input type="text" name="instansi" value="<?= htmlspecialchars($data['instansi'] ?? '') ?>" required><br>

        <label>Foto:</label>
        <input type="file" name="foto"><br>

        <?php if (!empty($data['foto'])): ?>
            <img src="uploads/<?= htmlspecialchars($data['foto']) ?>" width="100"><br>
        <?php endif; ?>

        <button type="submit">Simpan Perubahan</button>
        <a href="/navbar/admin/admin.php?page=guru">Batal</a>
    </form>
</body>
</html>

<?php $conn->close(); ?>
