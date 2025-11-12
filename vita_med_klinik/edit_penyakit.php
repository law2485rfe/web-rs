<?php include 'koneksi.php';
if(!isset($_GET['id'])){ header('Location: penyakit.php'); exit; }
$id=intval($_GET['id']);
$q=mysqli_query($conn, "SELECT * FROM penyakit WHERE id=$id");
$r=mysqli_fetch_assoc($q);
if(!$r){ header('Location: penyakit.php'); exit; }
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Edit Penyakit</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Edit Penyakit</h1></header>
<nav><a href="penyakit.php">Kembali</a></nav>
<main>
<div class="form-box">
  <form method="POST">
    <label>Nama Penyakit<input type="text" name="nama_penyakit" value="<?php echo htmlspecialchars($r['nama_penyakit']); ?>" required></label>
    <label>Deskripsi<textarea name="deskripsi" rows="4" required><?php echo htmlspecialchars($r['deskripsi']); ?></textarea></label>
    <div style="margin-top:12px"><button type="submit" name="update">Update</button></div>
  </form>
</div>

<?php
if(isset($_POST['update'])){
  $nama = mysqli_real_escape_string($conn, $_POST['nama_penyakit']);
  $desc = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  mysqli_query($conn, "UPDATE penyakit SET nama_penyakit='$nama', deskripsi='$desc' WHERE id=$id");
  header('Location: penyakit.php'); exit;
}
?>
</main></body></html>
