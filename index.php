<html>
<head>
<title>Website Almansur</title>
<link rel="icon" href="./sekolah.ico">
<link rel="stylesheet" type="text/css" href="css/main.css?v=2">
<link rel="stylesheet" type="text/css" href="css/menu.css">
<link rel="stylesheet" type="text/css" href="css/daftar.css">


<!-- FontAwesome untuk ikon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<div id="container">
   <div class="content">
   <div class="menu">
		<ul>
			<li><a href="index.php?page=home">Home</a></li>
			<li class="dropdown">
    			<a href="javascript:void(0)" class="dropbtn">Tentang Kami</a>
    			<div class="dropdown-content">
      			<a href= "index.php?page=sejarah">Sejarah</a>
      			<a href="index.php?page=visimisi">Visi dan Misi</a>
      			<a href="index.php?page=motto">Motto</a>
    			</div>
 				 </li>
			<li class="dropdown">
				<a href="javascript:void(0)" class="dropbtn">Keunggulan</a>
				<div class="dropdown-content">
      			<a href= "index.php?page=tpa">TPA Al Mansur</a>
      			<a href="index.php?page=tk">TK Islam Al Mansur</a>
    			</div>
				</li>
			<li><a href="index.php?page=berita">Berita</a></li>
			<li><a href="index.php?page=guru">Guru</a></li>
			<li class="dropdown">
				<a href="javascript:void(0)" class="dropbtn">PENDAFTARAN</a>
				<div class="dropdown-content">
				<a href= "index.php?page=info_pendaftaran">Info Pendaftaran</a>
      			<a href="index.php?page=daftar_sekarang">Daftar Sekarang</a>
      			</div>
 				 </li>
			<li><a href= "index.php?page=kritik_saran">Kritik dan Saran</a></li>
			<li style="float:right"><a href="index.php?page=login">Login</a></li>
						
		</ul>
	</div>
	<div class="header"><marquee class="judul-header">Selamat Datang di Website Yayasan Almansur</marquee></div>
       <!--Sobat bisa gunakan Text Lorem Ipsum disini-->
   </div>

   	<?php 
	if(isset($_GET['page'])){
		$page = $_GET['page'];
 
		switch ($page) {
			case 'home':
				include "halaman/home.php";
				break;
			case 'berita':
				include "halaman/berita.php";
				break;
					/* untuk halaman dropdown tentang kami*/
					case 'sejarah':
					include "halaman/sejarah.php";
					break;
					case 'visimisi':
					include "halaman/visimisi.php";
					break;
					case 'motto':
					include "halaman/motto.php";
					break;
				/* untuk halaman dropdown keunggulan*/
					case 'tpa':
					include "halaman/tpa.php";
					break;
					case 'tk':
					include "halaman/tk.php";
					break;
			case 'guru':
				include "halaman/guru.php";
				break;
				/* untuk halaman dropdown Pendaftaran*/
					case 'info_pendaftaran':
					include "halaman/info_pendaftaran.php";
					break;
					case 'daftar_sekarang':
					include "halaman/daftar_sekarang.php";
					break;
			/* untuk halaman dropdown kritik dan saran*/
			case 'kritik_saran':
				include "halaman/kritik_saran.php";
				break;	
			case 'login':
				include "admin\halaman/login.php";
				break;		
			default:
				echo "<center><h3>Maaf. Halaman tidak di temukan !</h3></center>";
				break;
		}
	}else{
		include "halaman/home.php";
	}
 
	 ?>
   
   
   <footer class="footer">
    <div class="footer-container">
        <div class="footer-section contact">
            <p><i class="fas fa-map-marker-alt"></i> <strong>Jl.Kebenaran Desa Dukun Rt.04/Rw.03 Karangtengah Demak</strong></p>
            <p><i class="fas fa-phone"></i> +62 813-9014-2323</p>
            <p><i class="fas fa-envelope"></i> <a href="mailto:yayasanalmansur983@gmail.com">yayasanalmansur983@gmail.com</a></p>
        </div>
        <div class="footer-section tentang kami">
            <h3>Tentang Kami</h3>
            <p>Kami berdedikasi untuk berbagi ilmu, mengembangkan potensi, dan menciptakan dampak sosial yang positif. Bersama, kita bisa membangun masa depan yang lebih baik!</p>
            <div class="social-icons">
			<div class="social-icons">
				<a href="https://www.youtube.com/channel/UCxxxxx" target="_blank"><i class="fab fa-youtube"></i></a>
				<a href="https://www.facebook.com/username" target="_blank"><i class="fab fa-facebook"></i></a>
				<a href="https://www.tiktok.com/@username" target="_blank"><i class="fab fa-tiktok"></i></a>
				<a href="https://www.instagram.com/username" target="_blank"><i class="fab fa-instagram"></i></a>
</div>

            </div>
        </div>
    </div>
</footer>


</div>
</body>
</html>