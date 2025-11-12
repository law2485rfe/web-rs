<?php include 'koneksi.php';
if(isset($_GET['id'])){
  $id=intval($_GET['id']);
  mysqli_query($conn, "DELETE FROM rawat_jalan WHERE id=$id");
}
header('Location: rawat_jalan.php'); exit;
?>