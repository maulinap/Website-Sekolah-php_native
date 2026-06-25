<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transisi Gambar Fullscreen dengan Teks</title>
    <style>
        /* Container utama */
        .slideshow-container {
            position: relative;
            width: 90vw; /* Lebar penuh layar */
            height: 100vh; /* Tinggi penuh layar */
            overflow: hidden;
        }

        /* Gambar dengan efek blur */
        .slideshow-container img {
            position: absolute;
            width: 90vw; /* Lebar penuh layar */
            height: 100vh; /* Tinggi penuh layar */
            object-fit: cover; /* Pastikan gambar menutupi seluruh layar */
            opacity: 0;
            animation: fade 6s infinite;
        }

        /* Animasi delay untuk setiap gambar */
        .slideshow-container img:nth-child(1) {
            animation-delay: 0s;
        }

        .slideshow-container img:nth-child(2) {
            animation-delay: 2s;
        }

        .slideshow-container img:nth-child(3) {
            animation-delay: 4s;
        }

        /* Efek fade */
        @keyframes fade {
            0% { opacity: 0; }
            33% { opacity: 1; }
            66% { opacity: 1; }
            100% { opacity: 0; }
        }

        
    </style>
</head>
<body>

<div class="slideshow-container">
   
    <!-- Gambar latar belakang dengan efek blur -->
    <img src="gambar/hari jadi kota demak.jpg">
    <img src="gambar/outbound parenting 1.jpg">
    <img src="gambar/outbound parenting.jpg">
</div>

</body>
</html>
