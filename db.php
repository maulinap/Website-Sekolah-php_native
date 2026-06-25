<?php 
$koneksi = mysqli_connect("localhost","root","2020Fika.","yayasan_almansur");
 
// Check connection
if (mysqli_connect_errno()){
	echo "Koneksi database gagal : " . mysqli_connect_error();
}
 
?>