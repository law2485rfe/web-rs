<?php include 'koneksi.php';
if(isset($_GET['id'])){
  $id = intval($_GET['id']);
  mysqli_query($conn, "DELETE FROM dokter WHERE id=$id");
}
header('Location: dokter.php');
exit;
?>