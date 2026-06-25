<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $target_dir = "uploads/"; // Folder tempat menyimpan file yang diunggah
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . basename($_FILES["upload_file"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Cek apakah file sudah ada
    if (file_exists($target_file)) {
        echo "Maaf, file sudah ada.";
        $uploadOk = 0;
    }

    // Batasi jenis file yang boleh diunggah
    $allowed_types = ["jpg", "jpeg", "png", "pdf"];
    if (!in_array($fileType, $allowed_types)) {
        echo "Maaf, hanya file JPG, JPEG, PNG, dan PDF yang diperbolehkan.";
        $uploadOk = 0;
    }

    // Batasi ukuran file (contoh: max 2MB)
    if ($_FILES["upload_file"]["size"] > 2000000) {
        echo "Maaf, ukuran file terlalu besar (maksimal 2MB).";
        $uploadOk = 0;
    }

    // Jika tidak ada kesalahan, unggah file
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["upload_file"]["tmp_name"], $target_file)) {
            echo "File " . htmlspecialchars(basename($_FILES["upload_file"]["name"])) . " berhasil diunggah.";
        } else {
            echo "Maaf, terjadi kesalahan saat mengunggah file.";
        }
    }
} else {
    echo "Akses ditolak.";
}
?>
