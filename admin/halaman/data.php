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
    <title>Data Admin</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

    <div class="container-admin">
        <h3>Data Admin</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Jabatan</th>
                <th>Hak Akses</th>
                <th>Aksi</th>
            </tr>
            <?php
            $sql = "SELECT * FROM admin";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row["id"]."</td>
                            <td>".$row["username"]."</td>
                            <td>".$row["nama_lengkap"]."</td>
                            <td>".$row["jabatan"]."</td>
                            <td>".$row["hak_akses"]."</td>
                            <td>";
                    // Hanya Operator yang bisa mengedit dan menghapus
                    if ($_SESSION['hak_akses'] == "Operator") {
                        echo "<a href='halaman/edit.php?id={$row['id']}' class='btn-edit'>Edit</a>
                              <a href='halaman/delete.php?id={$row['id']}' class='btn-delete' onclick='return confirm(\"Hapus data ini?\")'>Delete</a>";
                    } else {
                        echo "<button class='btn-disabled' disabled>Hanya Operator</button>";
                    }
                    echo "</td></tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada data</td></tr>";
            }
            ?>
        </table>

        <?php if ($_SESSION['hak_akses'] == "Operator") { ?>
            <button class="btn-tambah" onclick="window.location.href='halaman/tambah.php'">
                Tambah Admin
            </button>
        <?php } ?>

    </div>

</body>
</html>

<?php
$conn->close();
?>
