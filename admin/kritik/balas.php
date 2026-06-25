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
$sql = "SELECT * FROM kritik_saran WHERE id_kritik='$id_kritik'";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.history.back();</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Balas Kritik</title>
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="container-saran">
    <h3>Balas Kritik</h3>
    <form action="proses_balas.php" method="POST">
        <input type="hidden" name="id_kritik" value="<?php echo $data['id_kritik']; ?>">
        <input type="hidden" name="email" value="<?php echo $data['email']; ?>">
        
        <p><strong>Dari:</strong> <?php echo $data['nama']; ?></p>
        <p><strong>Email:</strong> <?php echo $data['email']; ?></p>
        <p><strong>No. Telepon:</strong> <?php echo $data['no_telp']; ?></p>
        <p><strong>Kritik:</strong> <?php echo $data['kritik']; ?></p>
        
        <label for="balasan">Balasan:</label>
        <textarea name="balasan" id="balasan" rows="5" required><?php echo isset($data['balasan']) ? $data['balasan'] : ''; ?></textarea>
        <br>
        <button type="submit">Kirim Balasan & Buka Email</button>
    </form>
</div>

</body>
</html>
