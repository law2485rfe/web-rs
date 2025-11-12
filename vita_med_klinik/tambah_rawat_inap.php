<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Tambah Rawat Inap</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Tambah Rawat Inap</h1></header>
<nav><a href="rawat_inap.php">Kembali</a></nav>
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
    <label>Kamar<input type="text" name="kamar" required></label>
    <div class="form-row">
      <label>Tanggal Masuk<input type="date" name="tanggal_masuk" required></label>
      <label>Tanggal Keluar<input type="date" name="tanggal_keluar"></label>
    </div>
    <div style="margin-top:12px"><button type="submit" name="simpan">Simpan</button></div>
  </form>
</div>

<?php
if(isset($_POST['simpan'])){
  $id_pasien = intval($_POST['id_pasien']);
  $id_dokter = intval($_POST['id_dokter']);
  $kamar = mysqli_real_escape_string($conn, $_POST['kamar']);
  $tgl_masuk = mysqli_real_escape_string($conn, $_POST['tanggal_masuk']);
  $tgl_keluar = isset($_POST['tanggal_keluar']) && $_POST['tanggal_keluar']!=='' ? mysqli_real_escape_string($conn, $_POST['tanggal_keluar']) : NULL;
  $tgl_keluar_sql = $tgl_keluar ? "'".$tgl_keluar."'" : "NULL";
  mysqli_query($conn, "INSERT INTO rawat_inap (id_pasien,id_dokter,kamar,tanggal_masuk,tanggal_keluar) VALUES ($id_pasien,$id_dokter,'$kamar','$tgl_masuk',$tgl_keluar_sql)");
  header('Location: rawat_inap.php'); exit;
}
?>
</main></body></html>
