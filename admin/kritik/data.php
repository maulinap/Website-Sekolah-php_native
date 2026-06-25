<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

include '../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kritik dan Saran</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <script type="text/javascript">
        function printData() {
            var printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>Cetak Laporan</title>');
            printWindow.document.write('</head><body>');

            // Menyembunyikan kolom aksi secara langsung dengan JavaScript
            var table = document.getElementById("tableContainer");
            var headers = table.getElementsByTagName("th");
            var rows = table.getElementsByTagName("tr");

            // Menghapus kolom aksi di header (th)
            if (headers.length > 0) {
                headers[headers.length - 1].style.display = 'none';  // Kolom aksi di header
            }

            // Menghapus kolom aksi di setiap baris data (td)
            for (var i = 0; i < rows.length; i++) {
                var cells = rows[i].getElementsByTagName("td");
                if (cells.length > 0) {
                    cells[cells.length - 1].style.display = 'none';  // Kolom aksi di baris data
                }
            }

            printWindow.document.write(table.innerHTML);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();

            // Mengembalikan kembali tampilan kolom aksi setelah pencetakan
            for (var i = 0; i < rows.length; i++) {
                var cells = rows[i].getElementsByTagName("td");
                if (cells.length > 0) {
                    cells[cells.length - 1].style.display = '';  // Mengembalikan kolom aksi
                }
            }

            if (headers.length > 0) {
                headers[headers.length - 1].style.display = '';  // Mengembalikan kolom aksi di header
            }
        }
    </script>
    <style>
        /* CSS khusus saat mencetak */
        @media print {
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            table, th, td {
                border: 1px solid black;
            }
            th, td {
                padding: 8px;
                text-align: left;
            }
            button {
                display: none; /* Menyembunyikan tombol cetak saat mencetak */
            }
        }
    </style>
</head>
<body>

<div class="container-saran">
    <h2>Data Kritik & Saran</h2>

    <!-- Tombol untuk mencetak laporan -->
    <button onclick="printData()">Cetak Laporan</button>

    <!-- Membungkus tabel dalam container untuk dicetak -->
    <div id="tableContainer">
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. Telepon</th>
                    <th>Kritik</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT * FROM kritik_saran";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row["id_kritik"]) . '</td>';
                    echo '<td>' . htmlspecialchars($row["nama"]) . '</td>';
                    echo '<td>' . htmlspecialchars($row["email"]) . '</td>';
                    echo '<td>' . htmlspecialchars($row["no_telp"]) . '</td>';
                    echo '<td>' . htmlspecialchars($row["kritik"]) . '</td>';
                    echo '<td><a class="btn-balas" href="kritik/proses_balas.php?id=' . $row["id_kritik"] . '">Balas</a></td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="6" style="text-align:center;">Tidak ada data.</td></tr>';
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<?php $conn->close(); ?>
</body>
</html>
