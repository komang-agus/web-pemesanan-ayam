<?php
  require 'koneksi_suplai.php';

  if(isset($_POST["submit"])){
    $nama_restoran = $_POST["nama_restoran"];
    $jenis_pesanan = $_POST["jenis_pesanan"];
    $jumlah_kg = $_POST["jumlah_kg"];
    $status_pengiriman = $_POST["status_pengiriman"];
    $query = "INSERT INTO pesanan_restoran(nama_restoran, jenis_pesanan, jumlah_kg, status_pengiriman) VALUES ('$nama_restoran', '$jenis_pesanan', $jumlah_kg, '$status_pengiriman')";
  
    $result = mysqli_query($koneksi, $query);
  
    if(mysqli_affected_rows($koneksi) > 0) {
      header("Location: index_pesanan.php");
      exit;
    }else {
      echo "Sistem Error: Gagal menambahkan data pesanan.";
    }
  }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Pesanan</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container form-container">
    <h1>Tambah Pesanan</h1>
    <form action="" method="post">
      <label for="nama_restoran">Nama restoran</label>
      <input type="text" name="nama_restoran" id="nama_restoran" required>

      <label for="jenis_pesanan">Jenis pesanan</label>
      <input type="text" name="jenis_pesanan" id="jenis_pesanan" placeholder="Contoh: Paha fillet" required>

      <label for="jumlah_kg">Jumlah pesanan (kg)</label>
      <input type="number" name="jumlah_kg" id="jumlah_kg" required>

      <label for="status_pengiriman">Status pengiriman</label>
      <select name="status_pengiriman" id="status_pengiriman">
        <option value="Menunggu Diproses">Menunggu Diproses</option>
        <option value="Sedang Dikirim">Sedang Dikirim</option>
        <option value="Selesai">Selesai</option>
      </select>

      <button type="submit" name="submit">Tambah Pesanan</button>
      <a href="index_pesanan.php" class="button-kembali">Batal</a>

    </form>
  </main>
</body>
</html>
