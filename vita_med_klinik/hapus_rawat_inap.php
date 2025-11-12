<?php include 'koneksi.php';
if(isset($_GET['id'])){
  $id=intval($_GET['id']);
  mysqli_query($conn, "DELETE FROM rawat_inap WHERE id=$id");
}
header('Location: rawat_inap.php'); exit;
?>