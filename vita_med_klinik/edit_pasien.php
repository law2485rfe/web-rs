<?php include 'koneksi.php';
if(!isset($_GET['id'])){ header('Location: pasien.php'); exit; }
$id = intval($_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM pasien WHERE id=$id");
$r = mysqli_fetch_assoc($q);
if(!$r){ header('Location: pasien.php'); exit; }
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Edit Pasien</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Edit Pasien</h1></header><nav><a href="pasien.php">Kembali</a></nav>
<main>
<div class="form-box">
  <form method="POST">
    <div class="form-row">
      <label>Nama<input type="text" name="nama" value="<?php echo htmlspecialchars($r['nama']); ?>" required></label>
      <label>Umur<input type="number" name="umur" value="<?php echo intval($r['umur']); ?>" required></label>
    </div>
    <label>Alamat<textarea name="alamat" rows="3" required><?php echo htmlspecialchars($r['alamat']); ?></textarea></label>
    <div style="margin-top:12px"><button type="submit" name="update">Update</button></div>
  </form>
</div>

<?php
if(isset($_POST['update'])){
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $umur = intval($_POST['umur']);
  $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
  mysqli_query($conn, "UPDATE pasien SET nama='$nama', umur=$umur, alamat='$alamat' WHERE id=$id");
  header('Location: pasien.php'); exit;
}
?>
</main></body></html>
