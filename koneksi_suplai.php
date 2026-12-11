<?php
  $host = "localhost";
  $user = "root";
  $pass = "";
  $db = "db_suplai_ayam";

  $koneksi = mysqli_connect($host, $user, $pass, $db);

  if(!$koneksi){
    die("Gagal terhubung dengan database!");
  }
?>