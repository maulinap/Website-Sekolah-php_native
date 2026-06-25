<?php
include '../../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Hindari SQL Injection dengan casting ke integer
    
    // Query untuk menghapus data
    $sql = "DELETE FROM admin WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Data admin berhasil dihapus.'); window.location='/navbar/admin/admin.php?page=data';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data admin.'); window.location='/navbar/admin/admin.php?page=data';</script>";
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('ID tidak ditemukan.'); window.location='/navbar/admin/admin.php?page=data';</script>";
}
?>
