<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Rawat Inap - Vita Med</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Rawat Inap</h1></header>
<nav><a href="index.php">Dashboard</a><a href="tambah_rawat_inap.php">+ Tambah Rawat Inap</a></nav>
<main>
  <div class="form-box">
    <h3>Catatan Rawat Inap</h3>
    <table>
      <tr><th>No</th><th>Pasien</th><th>Dokter</th><th>Kamar</th><th>Masuk</th><th>Keluar</th><th>Aksi</th></tr>
      <?php
      $no=1;
      $q=mysqli_query($conn, "SELECT r.id, p.nama as pasien, d.nama as dokter, r.kamar, r.tanggal_masuk, r.tanggal_keluar FROM rawat_inap r JOIN pasien p ON r.id_pasien=p.id JOIN dokter d ON r.id_dokter=d.id ORDER BY r.tanggal_masuk DESC");
      while($r=mysqli_fetch_assoc($q)){
        echo "<tr>
                <td>{$no}</td>
                <td>{$r['pasien']}</td>
                <td>{$r['dokter']}</td>
                <td>{$r['kamar']}</td>
                <td>{$r['tanggal_masuk']}</td>
                <td>{$r['tanggal_keluar']}</td>
                <td><a class='link-delete' href='hapus_rawat_inap.php?id={$r['id']}' onclick=\"return confirm('Hapus catatan?')\">Hapus</a></td>
              </tr>";
        $no++;
      }
      ?>
    </table>
  </div>
</main></body></html>
