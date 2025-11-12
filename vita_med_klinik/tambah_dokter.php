<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Dokter - Vita Med</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Tambah Dokter</h1></header>
<nav><a href="dokter.php">Kembali</a></nav>

<main>
  <div class="form-box">
    <form method="POST">
      <div class="form-row">
        <label>Nama
          <input type="text" name="nama" required>
        </label>
        <label>Spesialis
          <input type="text" name="spesialis" required>
        </label>
      </div>
      <div class="form-row">
        <label>No. HP
          <input type="text" name="no_hp" required>
        </label>
      </div>
      <div style="margin-top:12px">
        <button type="submit" name="simpan">Simpan Dokter</button>
      </div>
    </form>
  </div>

  <?php
  if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $spesialis = mysqli_real_escape_string($conn, $_POST['spesialis']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    mysqli_query($conn, "INSERT INTO dokter (nama, spesialis, no_hp) VALUES ('$nama','$spesialis','$no_hp')");
    header('Location: dokter.php');
    exit;
  }
  ?>
</main>
</body>
</html>
