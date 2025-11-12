<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Jenis Penyakit - Vita Med</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Jenis Penyakit</h1></header>
<nav><a href="index.php">Dashboard</a><a href="tambah_penyakit.php">+ Tambah Penyakit</a></nav>
<main>
  <div class="form-box">
    <h3>Daftar Penyakit</h3>
    <table>
      <tr><th>No</th><th>Nama Penyakit</th><th>Deskripsi</th><th>Aksi</th></tr>
      <?php
      $no=1;
      $q=mysqli_query($conn, "SELECT * FROM penyakit ORDER BY nama_penyakit ASC");
      while($r=mysqli_fetch_assoc($q)){
        echo "<tr>
                <td>{$no}</td>
                <td>{$r['nama_penyakit']}</td>
                <td>{$r['deskripsi']}</td>
                <td>
                  <a href='edit_penyakit.php?id={$r['id']}'>Edit</a> |
                  <a class='link-delete' href='hapus_penyakit.php?id={$r['id']}' onclick=\"return confirm('Hapus item?')\">Hapus</a>
                </td>
              </tr>";
        $no++;
      }
      ?>
    </table>
  </div>
</main></body></html>
