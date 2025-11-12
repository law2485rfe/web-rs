<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Tambah Pasien</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Tambah Pasien</h1></header>
<nav><a href="pasien.php">Kembali</a></nav>
<main>
<div class="form-box">
  <form method="POST">
    <div class="form-row">
      <label>Nama<input type="text" name="nama" required></label>
      <label>Umur<input type="number" name="umur" required></label>
    </div>
    <label>Alamat<textarea name="alamat" rows="3" required></textarea></label>
    <div style="margin-top:12px"><button type="submit" name="simpan">Simpan Pasien</button></div>
  </form>
</div>

<?php
if(isset($_POST['simpan'])){
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $umur = intval($_POST['umur']);
  $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
  mysqli_query($conn, "INSERT INTO pasien (nama, umur, alamat) VALUES ('$nama',$umur,'$alamat')");
  header('Location: pasien.php'); exit;
}
?>
</main></body></html>
