<?php 
include "../db_conn.php";
$name = ucwords($_POST['name']);
$id = $_POST['id'];
$icon = ucwords($_POST['icon']);

$sql = "UPDATE `category` SET 
`name`='$name',
`icon`='$icon'
Where category_id = '$id'";
mysqli_query($conn, $sql);

header("location:index.php?message=updated");
?>