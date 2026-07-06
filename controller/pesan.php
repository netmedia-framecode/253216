<?php
  
          require_once("../../config/Base.php");
          require_once("../../config/Auth.php");
          require_once("../../config/Alert.php");
          require_once("../../views/pesan/redirect.php");

$select_kontak = "SELECT * FROM kontak ORDER BY tanggal_kirim DESC, id_kontak DESC";
$views_kontak = mysqli_query($conn, $select_kontak);

if (isset($_POST["delete_kontak"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (kontak($conn, $validated_post, $action = "delete") > 0) {
    $message = "Pesan berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: kotak-masuk");
    exit();
  }
}
