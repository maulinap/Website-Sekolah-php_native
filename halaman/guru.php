<?php
// Memanggil koneksi database
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Guru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: auto;
        }
        .kartu-guru {
            display: flex;
            align-items: center;
            background: #fff;
            padding: 15px;
            margin: 15px 0;
            border-radius: 10px;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.1);
        }
        .foto-guru {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgb(108, 206, 219);
            margin: 0 15px;
            object-position: top;
        }
        .info-guru {
            text-align: left;
            flex-grow: 1;
        }
        .info-guru table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-guru th, .info-guru td {
            padding: 8px;
            border: 1px solid #ddd;
            background: rgb(15, 183, 209);
        }
        .kartu-guru:nth-child(odd) {
            flex-direction: row-reverse;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>DAFTAR TENAGA PENDIDIK DAN KEPENDIDIKAN</h2>

        <?php
        $query = "SELECT * FROM guru";
        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)) {
            $nama = htmlspecialchars($row['nama']);
            $email = htmlspecialchars($row['email']);
            $tanggal_lahir =  htmlspecialchars($row['tanggal_lahir']);
            $instansi = htmlspecialchars($row['instansi']);
            $aktif_mengajar = date('d F Y', strtotime($row['aktif_mengajar']));
            $foto = htmlspecialchars($row['foto']);

            echo "
            <div class='kartu-guru'>
                <img src='gambar/$foto' alt='$nama' class='foto-guru'>
                <div class='info-guru'>
                    <table>
                        <tr><th>Nama</th><td>$nama</td></tr>
                        <tr><th>Tanggal Lahir</th><td> $tanggal_lahir</td></tr>
                        <tr><th>Instansi</th><td>$instansi</td></tr>
                        <tr><th>Aktif Mengajar</th><td>$aktif_mengajar</td></tr>
                        <tr><th>Email</th><td>$email</td></tr>
                    </table>
                </div>
            </div>";
        }
        ?>
    </div>
</body>
</html>
