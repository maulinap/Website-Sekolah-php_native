<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <title>Halaman Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <h1 class="welcome-text">Dashboard Administrator</h1>

    <div class="chart-wrapper">
    <!-- Grafik Jumlah Anak -->
    <div class="chart-container">
        <h3>Jumlah Anak Per Tahun</h3>
        <canvas id="chartAnak"></canvas>
    </div>

    <!-- Grafik Jumlah Guru -->
    <div class="chart-container2">
        <h3>Jumlah Guru Per Tahun</h3>
        <canvas id="chartGuru"></canvas>
    </div>
</div>


    <script>
        // Grafik Jumlah Anak
        const ctxAnak = document.getElementById('chartAnak').getContext('2d');
        const chartAnak = new Chart(ctxAnak, {
            type: 'bar',
            data: {
                labels: ['2021', '2022', '2023', '2024', '2025'],
                datasets: [
                    {
                        label: 'TK Islam Al Mansur',
                        data: [16, 22, 30, 40, 0],
                        backgroundColor: 'rgba(54, 162, 235, 0.6)'
                    },
                    {
                        label: 'TPA Al Mansur',
                        data: [10, 14, 16, 20, 0],
                        backgroundColor: 'rgba(255, 99, 132, 0.6)'
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Grafik Jumlah Guru
        const ctxGuru = document.getElementById('chartGuru').getContext('2d');
        const chartGuru = new Chart(ctxGuru, {
            type: 'bar',
            data: {
                labels: ['2021', '2022', '2023', '2024', '2025'],
                datasets: [
                    {
                        label: 'Jumlah Guru',
                        data: [6, 7, 7, 8, 8],
                        backgroundColor: 'rgba(75, 192, 75, 0.6)' // Warna hijau
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</body>
</html>
