<?php
  require 'koneksi_suplai.php';

  $id_target = $_GET["id"];
  $query_select = "SELECT * FROM pesanan_restoran WHERE id_pesanan = $id_target";
  $result = mysqli_query($koneksi, $query_select);
  $pesanan = mysqli_fetch_assoc($result);

  $pesan = '';

  if(isset($_POST['submit'])) {
    $nama_restoran = $_POST["nama_restoran"];
    $jenis_pesanan = $_POST["jenis_pesanan"];
    $jumlah_kg = $_POST["jumlah_kg"];
    $status_pengiriman = $_POST["status_pengiriman"];

    $query = "UPDATE pesanan_restoran SET 
    nama_restoran = '$nama_restoran', 
    jenis_pesanan = '$jenis_pesanan',
    jumlah_kg = $jumlah_kg, 
    status_pengiriman = '$status_pengiriman' 
    WHERE id_pesanan= $id_target";

    mysqli_query($koneksi, $query);

    if(mysqli_affected_rows($koneksi) > 0) {
      $pesan = 'Perubahan berhasil disimpan.';
      $result = mysqli_query($koneksi, $query_select);
      $pesanan = mysqli_fetch_assoc($result);
    } else {
      $pesan = 'Tidak ada data yang diubah atau perubahan gagal disimpan.';
    }
  }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Pesanan</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container form-container">
    <h1>Edit Pesanan</h1>
    <?php if ($pesan !== ''): ?>
      <p role="status"><?= $pesan; ?></p>
    <?php endif; ?>
    <form action="" method="post">
      <label for="nama_restoran">Nama restoran</label>
      <input type="text" name="nama_restoran" id="nama_restoran" value="<?= htmlspecialchars($pesanan["nama_restoran"]); ?>" required>

      <label for="jenis_pesanan">Jenis pesanan</label>
      <input type="text" name="jenis_pesanan" id="jenis_pesanan" value="<?= htmlspecialchars($pesanan["jenis_pesanan"]); ?>" required>

      <label for="jumlah_kg">Jumlah pesanan (kg)</label>
      <input type="number" name="jumlah_kg" id="jumlah_kg" value="<?= htmlspecialchars($pesanan["jumlah_kg"]); ?>" required>

      <label for="status_pengiriman">Status pengiriman</label>
      <select name="status_pengiriman" id="status_pengiriman">
        <option value="Menunggu Diproses" <?= ($pesanan["status_pengiriman"] == "Menunggu Diproses") ? 'selected' : '' ;?>>Menunggu Diproses</option>
        <option value="Sedang Dikirim" <?= ($pesanan["status_pengiriman"] == "Sedang Dikirim") ? 'selected' : '' ;?>>Sedang Dikirim</option>
        <option value="Selesai" <?= ($pesanan["status_pengiriman"] == "Selesai") ? 'selected' : '' ;?>>Selesai</option>
      </select>

      <button type="submit" name="submit">Simpan Perubahan</button>
      <a href="index_pesanan.php" class="button-kembali">Kembali</a>

    </form>
  </main>
</body>
</html>
