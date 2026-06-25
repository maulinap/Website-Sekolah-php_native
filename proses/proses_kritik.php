<?php
include '../config/koneksi.php';
if (isset($_POST['submit'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $telp = $_POST['telp'];
  $kritik = $_POST['kritik'];
// id_produk bernilai '' karena kita set auto increment
$sql = "INSERT INTO kritik_saran ( nama, email, no_telp, kritik)
VALUES ( '$nama', '$email','$telp','$kritik')";

if ($conn->query($sql) === TRUE) {
    // pesan jika data tersimpan
    echo "<script>alert('Terima Kasih Kritik & Saran Anda'); window.location.href='../index.php?page=kritik_saran'</script>";
  } else {
    // pesan jika data gagal disimpan
    echo "<script>alert('Mohon Maaf Terjadi Kendala'); window.location.href='../index.php?page=kritik_saran'</script>";
  }
} else {
  // jika coba akses langsung halaman ini akan diredirect ke halaman index
  header('Location: ../index.php');
}