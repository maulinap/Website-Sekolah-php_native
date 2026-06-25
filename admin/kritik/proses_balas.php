<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

include '../../config/koneksi.php';

$id_kritik = $_GET['id'] ?? '';

if (!$id_kritik) {
    echo "<script>alert('ID tidak valid'); window.history.back();</script>";
    exit();
}

$sql = "SELECT * FROM kritik_saran WHERE id_kritik=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_kritik);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.history.back();</script>";
    exit();
}

$email = $data['email'];
$nama = $data['nama'];
$kritik = $data['kritik'];
$defaultBalasan = "Berikut adalah balasan kami: Terima kasih atas kritik dan saran Anda. \n\n"; // Isi bisa dikembangkan

// Buat URL untuk Gmail
$subject = rawurlencode("Balasan atas kritik Anda");
$body = rawurlencode("Halo $nama,\n\n$defaultBalasan\n\nKritik Anda:\n$kritik");
$mailto = "https://mail.google.com/mail/?view=cm&fs=1&to=$email&su=$subject&body=$body";

// Tampilkan popup dan buka Gmail
echo "<script>
    alert('Silakan kirim email balasan melalui aplikasi email Anda.');
    window.open('$mailto', '_blank');
    setTimeout(function() {
        window.location.href = 'http://localhost:9090/navbar/admin/admin.php?page=kritik';
    }, 2000);
</script>";

$stmt->close();
$conn->close();
?>
