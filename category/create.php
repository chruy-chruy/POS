<?php 

include "../db_conn.php";
$name = ucwords($_POST['name']);
$icon = $_POST['icon'];

$sql = "INSERT INTO `category`(`name`,`icon` )
 VALUES ('$name','$icon')";

mysqli_query($conn, $sql);
header("location:index.php?message=Create Succes");
?>