<?php 

include "../db_conn.php";

$name = ucwords($_POST['name']);
$details = ucwords($_POST['details']);
$quantity = ucwords($_POST['quantity']);
$price = ucwords($_POST['price']);
$brand = ucwords($_POST['brand']);
$selling_price = ucwords($_POST['selling_price']);
$revenue = ucwords($_POST['revenue']);
$category = ucwords($_POST['category']);
$id = $_GET['id'];

$image_sql = "";

// Handle file upload if provided
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // allow only image files
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array($imageFileType, $allowed_types)) {

        // fetch old image to delete it
        $res = mysqli_query($conn, "SELECT image FROM items WHERE item_number = $id");
        $old = mysqli_fetch_assoc($res);
        if (!empty($old['image']) && file_exists($target_dir . $old['image'])) {
            unlink($target_dir . $old['image']); // delete old file
        }

        // upload new image
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_sql = ", `image`='" . $file_name . "'";
        } else {
            header("location:edit-product.php?id=$id&error=upload_failed");
            exit;
        }
    } else {
        header("location:edit-product.php?id=$id&error=invalid_file");
        exit;
    }
}

$sql = "UPDATE `items` SET 
`name`='$name',
`details`='$details',
`quantity`='$quantity',
`price`='$price',
`brand`='$brand',
`selling_price`='$selling_price',
`revenue`='$revenue',
`category`='$category'
$image_sql
WHERE item_number = $id";

mysqli_query($conn, $sql);

header("location:index.php?message=updated");
?>
