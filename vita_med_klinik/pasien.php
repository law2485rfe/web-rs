<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Data Pasien - Vita Med</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Data Pasien</h1></header>
<nav><a href="index.php">Dashboard</a><a href="tambah_pasien.php">+ Tambah Pasien</a><a href="dokter.php">Data Dokter</a></nav>
<main>
  <div class="form-box">
    <h3>Daftar Pasien</h3>
    <table>
      <tr><th>No</th><th>Nama</th><th>Umur</th><th>Alamat</th><th>Aksi</th></tr>
      <?php
      $no=1;
      $q=mysqli_query($conn, "SELECT * FROM pasien ORDER BY nama ASC");
      while($r=mysqli_fetch_assoc($q)){
        echo "<tr>
                <td>{$no}</td>
                <td>{$r['nama']}</td>
                <td>{$r['umur']}</td>
                <td>{$r['alamat']}</td>
                <td>
                  <a href='edit_pasien.php?id={$r['id']}'>Edit</a> |
                  <a class='link-delete' href='hapus_pasien.php?id={$r['id']}' onclick=\"return confirm('Hapus pasien ini?')\">Hapus</a>
                </td>
              </tr>";
        $no++;
      }
      ?>
    </table>
  </div>
</main></body></html>
