<?php include 'koneksi.php';
if(!isset($_GET['id'])){ header('Location: dokter.php'); exit; }
$id = intval($_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM dokter WHERE id=$id");
$d = mysqli_fetch_assoc($q);
if(!$d){ header('Location: dokter.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Edit Dokter</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Edit Dokter</h1></header>
<nav><a href="dokter.php">Kembali</a></nav>
<main>
  <div class="form-box">
    <form method="POST">
      <div class="form-row">
        <label>Nama
          <input type="text" name="nama" value="<?php echo htmlspecialchars($d['nama']); ?>" required>
        </label>
        <label>Spesialis
          <input type="text" name="spesialis" value="<?php echo htmlspecialchars($d['spesialis']); ?>" required>
        </label>
      </div>
      <div class="form-row">
        <label>No. HP
          <input type="text" name="no_hp" value="<?php echo htmlspecialchars($d['no_hp']); ?>" required>
        </label>
      </div>
      <div style="margin-top:12px">
        <button type="submit" name="update">Update</button>
      </div>
    </form>
  </div>

  <?php
  if(isset($_POST['update'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $spesialis = mysqli_real_escape_string($conn, $_POST['spesialis']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    mysqli_query($conn, "UPDATE dokter SET nama='$nama', spesialis='$spesialis', no_hp='$no_hp' WHERE id=$id");
    header('Location: dokter.php'); exit;
  }
  ?>
</main>
</body></html>
