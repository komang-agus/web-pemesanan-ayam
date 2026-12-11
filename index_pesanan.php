<?php
  require 'koneksi_suplai.php';

  $query = "SELECT * FROM pesanan_restoran";
  $result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Pesanan</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <h1>Daftar Pesanan</h1>
    <a class="button" href="tambah_pesanan.php">Tambah Pesanan</a>
    <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th scope="col">No</th>
            <th scope="col">Nama Restoran</th>
            <th scope="col">Jenis Pesanan</th>
            <th scope="col">Jumlah Pesanan (kg)</th>
            <th scope="col">Status Pengiriman</th>
            <th scope="col">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $nomor = 1;
          while ($baris = mysqli_fetch_assoc($result)) {
          ?>
            <tr>
              <td><?= $nomor; ?></td>
              <td><?= htmlspecialchars($baris["nama_restoran"]); ?></td>
              <td><?= htmlspecialchars($baris["jenis_pesanan"]); ?></td>
              <td><?= htmlspecialchars($baris["jumlah_kg"]); ?></td>
              <td><?= htmlspecialchars($baris["status_pengiriman"]); ?></td>
              <td>
                <a class="button" href="edit_pesanan.php?id=<?= $baris['id_pesanan']; ?>">Edit</a>
                <a class="button button-hapus" href="hapus_pesanan.php?id=<?= $baris['id_pesanan']; ?>" onclick="return confirm('Yakin ingin menghapus pesanan ini?');">Hapus</a>
              </td>
            </tr>
          <?php
            $nomor++;
          }
          ?>
          <?php if ($nomor === 1): ?>
            <tr><td colspan="6">Belum ada pesanan.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
