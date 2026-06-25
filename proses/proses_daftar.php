<?php
include '../config/koneksi.php';

if (isset($_POST['submit'])) {
  $nama_siswa     = $_POST['nama_siswa'];
  $nik            = $_POST['nik'];
  $jenis_kelamin  = $_POST['jenis_kelamin'];
  $nama_ortu      = $_POST['nama_ortu'];
  $alamat         = $_POST['alamat'];
  $tempat_lahir   = $_POST['tempat_lahir'];
  $tgl_lahir      = $_POST['tgl_lahir'];
  $telp           = $_POST['telp'];
  $lembaga        = $_POST['lembaga'];

  // Cek error upload
  if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    echo "<script>alert('Upload error code: " . $_FILES['file']['error'] . "'); window.location.href='../index.php?page=daftar_sekarang'</script>";
    exit;
  }

  // Validasi ekstensi file
  $nama_file = $_FILES['file']['name'];
  $tmp_file = $_FILES['file']['tmp_name'];
  $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
  $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];

  if (!in_array($ext, $allowed_ext)) {
    echo "<script>alert('Ekstensi file tidak diperbolehkan. Hanya JPG, PNG, PDF'); window.location.href='../index.php?page=daftar_sekarang'</script>";
    exit;
  }

  // Rename nama file agar aman dan unik
  $nama_file_baru = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $nama_file);

  // Tentukan folder tujuan dan pastikan folder ada
  $folder_tujuan = "../berkas/";
  if (!is_dir($folder_tujuan)) {
    mkdir($folder_tujuan, 0775, true);
  }

  $path_simpan = $folder_tujuan . $nama_file_baru;

  // Pindahkan file ke folder tujuan
  if (move_uploaded_file($tmp_file, $path_simpan)) {
    // Simpan ke database
    $q = $conn->query("INSERT INTO pendaftaran 
      (nama_siswa, nik, jenis_kelamin, nama_ortu, alamat, tempat_lahir, tgl_lahir, telp, lembaga, file) 
  VALUES 
  ('$nama_siswa', '$nik', '$jenis_kelamin', '$nama_ortu', '$alamat', '$tempat_lahir', '$tgl_lahir', '$telp', '$lembaga', '$nama_file_baru')");

    if ($q) {
      echo "<script>alert('Terimakasih Sudah Melakukan Pendaftaran'); window.location.href='../index.php?page=daftar_sekarang'</script>";
    } else {
      echo "<script>alert('Data gagal disimpan ke database'); window.location.href='../index.php?page=daftar_sekarang'</script>";
    }
  } else {
    echo "<script>alert('Gagal memindahkan file ke folder tujuan'); window.location.href='../index.php?page=daftar_sekarang'</script>";
  }

} else {
  header('Location: ../index.php');
}
?>
