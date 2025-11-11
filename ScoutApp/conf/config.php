<?php
$koneksi = mysqli_connect('localhost','root','','app');

if(!$koneksi){
  die("Koneksi Gagal:". mysqli_connect_error());
}
?>
