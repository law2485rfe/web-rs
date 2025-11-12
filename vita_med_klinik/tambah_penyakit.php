<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Tambah Penyakit</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Tambah Penyakit</h1></header>
<nav><a href="penyakit.php">Kembali</a></nav>
<main>
<div class="form-box">
  <form method="POST">
    <label>Nama Penyakit<input type="text" name="nama_penyakit" required></label>
    <label>Deskripsi<textarea name="deskripsi" rows="4" required></textarea></label>
    <div style="margin-top:12px"><button type="submit" name="simpan">Simpan</button></div>
  </form>
</div>

<?php
if(isset($_POST['simpan'])){
  $nama = mysqli_real_escape_string($conn, $_POST['nama_penyakit']);
  $desc = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  mysqli_query($conn, "INSERT INTO penyakit (nama_penyakit, deskripsi) VALUES ('$nama','$desc')");
  header('Location: penyakit.php'); exit;
}
?>
</main></body></html>
