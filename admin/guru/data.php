<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah pengguna sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

// Memanggil koneksi database
include '../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <title>Data Guru</title>
</head>
<body>

<!-- Container Guru -->
<div class="container-guru">
    <h3>Data Guru</h3>
    <table>
        <tr>
            <th>ID Guru</th>
            <th>Nama</th>
            <th>Tanggal Lahir</th>
            <th>Email</th>
            <th>Aktif Mangajar</th>
            <th>Instansi</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>

        <?php
        $sql = "SELECT * FROM guru";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Gunakan rawurlencode() untuk menghindari error path gambar
                $foto = !empty($row["foto"]) ? "/navbar/gambar/" . rawurlencode($row["foto"]) : "/navbar/gambar/default.jpg";
                
                echo "<tr>
                        <td>".$row["id_guru"]."</td>
                        <td>".$row["nama"]."</td>
                        <td>".$row["tanggal_lahir"]."</td>
                        <td>".$row["email"]."</td>
                        <td>".$row["aktif_mengajar"]."</td>
                        <td>".$row["instansi"]."</td>
                        <td>
                            <img src='$foto' alt='Foto Guru' width='100' height='100' style='object-fit: cover;'>
                        </td>
                        <td>";
                
                // Hanya Operator yang bisa mengedit dan menghapus
                if ($_SESSION['hak_akses'] == "Operator") {
                    echo "<a href='guru/edit.php?id={$row['id_guru']}' class='btn btn-edit'>Edit</a>
                          <a href='guru/delete.php?id={$row['id_guru']}' class='btn btn-delete' onclick='return confirm(\"Hapus data ini?\")'>Delete</a>";
                } else {
                    echo "<button class='btn-disabled' disabled>Hanya Operator</button>";
                }

                echo "</td></tr>";
            }
        }
        ?>
    </table>

    <?php if ($_SESSION['hak_akses'] == "Operator") { ?>
        <a href="guru/tambah.php" class="btn btn-tambah">Tambah Guru</a>
    <?php } ?>

</div>

</body>
</html>

<?php
$conn->close();
?>
