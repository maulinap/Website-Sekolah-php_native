<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../index.php?pesan=belum_login");
    exit();
}

include '../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftaran</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <script type="text/javascript">
        function printData() {
            var printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>Cetak Laporan</title>');
            printWindow.document.write('<style>');
            printWindow.document.write(`
                body {
                    font-family: Arial, sans-serif;
                    margin: 20px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse !important;
                }
                th, td {
                    border: 1px solid black !important;
                    padding: 8px !important;
                    text-align: left !important;
                }
                th {
                    background-color: #f0f0f0 !important;
                }
            `);
            printWindow.document.write('</style>');
            printWindow.document.write('</head><body>');

            var table = document.getElementById("tableContainer");
            var headers = table.getElementsByTagName("th");
            var rows = table.getElementsByTagName("tr");

            if (headers.length > 0) {
                headers[headers.length - 1].style.display = 'none';
            }

            for (var i = 0; i < rows.length; i++) {
                var cells = rows[i].getElementsByTagName("td");
                if (cells.length > 0) {
                    cells[cells.length - 1].style.display = 'none';
                }
            }

            printWindow.document.write(table.innerHTML);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();

            for (var i = 0; i < rows.length; i++) {
                var cells = rows[i].getElementsByTagName("td");
                if (cells.length > 0) {
                    cells[cells.length - 1].style.display = '';
                }
            }

            if (headers.length > 0) {
                headers[headers.length - 1].style.display = '';
            }
        }
    </script>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container-pendaftaran {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 12px;
            background-color: #fdfdfd;
        }

        h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
            font-size: 14px;
        }

        table th {
            background-color: #f0f0f0;
        }

        a.download-link {
            color: #007bff;
            text-decoration: none;
        }

        a.download-link:hover {
            text-decoration: underline;
        }

        @media print {
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
            }

            table {
                width: 100%;
                border-collapse: collapse !important;
            }

            th, td {
                border: 1px solid black !important;
                padding: 8px !important;
                text-align: left !important;
            }

            th {
                background-color: #f0f0f0 !important;
            }

            button {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="container-pendaftaran">
    <h3>Data Pendaftaran</h3>
    <button onclick="printData()">Cetak Laporan</button>

    <div id="tableContainer">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Siswa</th>
                    <th>NIK</th>
                    <th>Jenis Kelamin</th>
                    <th>Nama Orang Tua</th>
                    <th>Alamat</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>No. Telepon</th>
                    <th>Lembaga</th>
                    <th>Berkas</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM pendaftaran";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?= $row["id_daftar"] ?></td>
                            <td><?= $row["nama_siswa"] ?></td>
                            <td><?= $row["nik"] ?></td>
                            <td><?= $row["jenis_kelamin"] ?></td>
                            <td><?= $row["nama_ortu"] ?></td>
                            <td><?= $row["alamat"] ?></td>
                            <td><?= $row["tempat_lahir"] ?></td>
                            <td><?= $row["tgl_lahir"] ?></td>
                            <td><?= $row["telp"] ?></td>
                            <td><?= $row["lembaga"] ?></td>
                            <td>
                                <a class="download-link" href="../berkas/<?= $row["file"] ?>" download>
                                    📎 Unduh
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='11' style='text-align:center;'>Tidak ada data pendaftaran.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php $conn->close(); ?>

</body>
</html>
