<?php
include '../../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Pastikan ID berupa integer

    // Sesuaikan nama kolom primary key jika bukan 'id'
    $sql = "DELETE FROM guru WHERE id_guru = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Data guru berhasil dihapus.'); window.location='/navbar/admin/admin.php?page=guru';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data guru.'); window.location='/navbar/admin/admin.php?page=guru';</script>";
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('ID tidak ditemukan.'); window.location='/navbar/admin/admin.php?page=guru';</script>";
}
?>
