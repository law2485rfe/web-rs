<?php include 'koneksi.php';
if(isset($_GET['id'])){
  $id=intval($_GET['id']);
  mysqli_query($conn, "DELETE FROM penyakit WHERE id=$id");
}
header('Location: penyakit.php'); exit;
?>