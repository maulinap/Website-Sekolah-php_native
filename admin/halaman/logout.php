<?php
// Mulai session
session_start();

// Hapus semua session
session_destroy();

// Redirect dengan alert menggunakan JavaScript
echo "<script>
    alert('Anda berhasil logout');
    window.location.href = '../../index.php?page=home'; 
</script>";

// Pastikan tidak ada kode lain yang dieksekusi setelah redirect
exit;
?>
