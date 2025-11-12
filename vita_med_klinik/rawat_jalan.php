<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Rawat Jalan - Vita Med</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Rawat Jalan</h1></header>
<nav><a href="index.php">Dashboard</a><a href="tambah_rawat_jalan.php">+ Tambah Rawat Jalan</a></nav>
<main>
  <div class="form-box">
    <h3>Catatan Rawat Jalan</h3>
    <table>
      <tr><th>No</th><th>Pasien</th><th>Dokter</th><th>Tanggal</th><th>Keluhan</th><th>Aksi</th></tr>
      <?php
      $no=1;
      $q=mysqli_query($conn, "SELECT r.id, p.nama as pasien, d.nama as dokter, r.tanggal, r.keluhan FROM rawat_jalan r JOIN pasien p ON r.id_pasien=p.id JOIN dokter d ON r.id_dokter=d.id ORDER BY r.tanggal DESC");
      while($r=mysqli_fetch_assoc($q)){
        echo "<tr>
                <td>{$no}</td>
                <td>{$r['pasien']}</td>
                <td>{$r['dokter']}</td>
                <td>{$r['tanggal']}</td>
                <td>{$r['keluhan']}</td>
                <td><a class='link-delete' href='hapus_rawat_jalan.php?id={$r['id']}' onclick=\"return confirm('Hapus catatan?')\">Hapus</a></td>
              </tr>";
        $no++;
      }
      ?>
    </table>
  </div>
</main></body></html>
