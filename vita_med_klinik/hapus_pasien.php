<?php include 'koneksi.php';
if(isset($_GET['id'])){
  $id=intval($_GET['id']);
  mysqli_query($conn, "DELETE FROM pasien WHERE id=$id");
}
header('Location: pasien.php'); exit;
?>