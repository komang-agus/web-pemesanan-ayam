<?php
  require 'koneksi_suplai.php';

  $id_target = $_GET['id'];
  $query = "DELETE FROM pesanan_restoran WHERE id_pesanan = $id_target";
  
  mysqli_query($koneksi, $query);

  if(mysqli_affected_rows($koneksi) > 0) {
    header("Location: index_pesanan.php");
    exit;
  }else {
    echo "Sistem Error: Gagal menghapus data pesanan.";
  }
?>