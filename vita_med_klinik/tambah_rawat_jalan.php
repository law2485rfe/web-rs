<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Tambah Rawat Jalan</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Tambah Rawat Jalan</h1></header>
<nav><a href="rawat_jalan.php">Kembali</a></nav>
<main>
<div class="form-box">
  <form method="POST">
    <label>Pasien
      <select name="id_pasien" required>
        <option value="">-- Pilih Pasien --</option>
        <?php $pq=mysqli_query($conn, "SELECT * FROM pasien ORDER BY nama"); while($pp=mysqli_fetch_assoc($pq)){ echo "<option value='{$pp['id']}'>{$pp['nama']}</option>"; } ?>
      </select>
    </label>
    <label>Dokter
      <select name="id_dokter" required>
        <option value="">-- Pilih Dokter --</option>
        <?php $dq=mysqli_query($conn, "SELECT * FROM dokter ORDER BY nama"); while($dd=mysqli_fetch_assoc($dq)){ echo "<option value='{$dd['id']}'>{$dd['nama']} ({$dd['spesialis']})</option>"; } ?>
      </select>
    </label>
    <label>Tanggal<input type="date" name="tanggal" required></label>
    <label>Keluhan<textarea name="keluhan" rows="3" required></textarea></label>
    <div style="margin-top:12px"><button type="submit" name="simpan">Simpan</button></div>
  </form>
</div>

<?php
if(isset($_POST['simpan'])){
  $id_pasien = intval($_POST['id_pasien']);
  $id_dokter = intval($_POST['id_dokter']);
  $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
  $keluhan = mysqli_real_escape_string($conn, $_POST['keluhan']);
  mysqli_query($conn, "INSERT INTO rawat_jalan (id_pasien,id_dokter,tanggal,keluhan) VALUES ($id_pasien,$id_dokter,'$tanggal','$keluhan')");
  header('Location: rawat_jalan.php'); exit;
}
?>
</main></body></html>
