<?php
@include "config.php";

$id = $_GET["id"];
$sql = "DELETE FROM `user_form` WHERE ID = $id";
$result = mysqli_query($conn, $sql);

if ($result) {
  header("Location: userview.php?msg=Data deleted successfully");
} else {
  echo "Failed: " . mysqli_error($conn);
}
