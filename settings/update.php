<?php 

include "../db_conn.php";

$id = $_GET['id'];
$name = ucwords($_POST['name']);
$details = ucwords($_POST['details']);

$image_sql = "";

// Handle image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Allowed file types
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($imageFileType, $allowed_types)) {

        // Get old image and delete it
        $res = mysqli_query($conn, "SELECT image FROM settings WHERE id = '$id'");
        $old = mysqli_fetch_assoc($res);

        if (!empty($old['image']) && file_exists($target_dir . $old['image'])) {
            unlink($target_dir . $old['image']);
        }

        // Upload new image
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_sql = ", image='$file_name'";
        } else {
            header("location:edit-settings.php?id=$id&error=upload_failed");
            exit;
        }

    } else {
        header("location:edit-settings.php?id=$id&error=invalid_file");
        exit;
    }
}

// Update query
$sql = "UPDATE settings SET 
            name='$name',
            details='$details'
            $image_sql
        WHERE id='$id'";

mysqli_query($conn, $sql);

// Redirect
header("location:index.php?message=updated");

?>