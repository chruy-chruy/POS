<?php 
include "../db_conn.php";

$supplier = ($_POST['supplier']);
$name = ucwords($_POST['name']);
$details = ucwords($_POST['details']);
$quantity = ucwords($_POST['quantity']);
$price = ucwords($_POST['price']);
$brand = ucwords($_POST['brand']);
$selling_price = ucwords($_POST['selling_price']);
$revenue = ucwords($_POST['revenue']);
$category = ucwords($_POST['category']);

$uploadedFile = "";

// File upload handling
if (isset($_FILES["product_file"]) && $_FILES["product_file"]["error"] == 0) {
    $targetDir = "../uploads/"; 
    $fileName = time() . "_" . basename($_FILES["product_file"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
    $allowTypes = array("jpg","jpeg","png","gif","pdf");

    if (in_array(strtolower($fileType), $allowTypes)) {
        if (move_uploaded_file($_FILES["product_file"]["tmp_name"], $targetFilePath)) {
            $uploadedFile = $fileName;
        } else {
            $error = "File upload failed";
        }
    } else {
        $error = "Invalid file type";
    }
} elseif (isset($_FILES["product_file"]) && $_FILES["product_file"]["error"] != 4) {
    $error = "File upload error";
}

// Redirect back if error found
if (isset($error)) {
    $params = http_build_query([
        "supplier" => $supplier,
        "name" => $name,
        "details" => $details,
        "quantity" => $quantity,
        "price" => $price,
        "brand" => $brand,
        "selling_price" => $selling_price,
        "revenue" => $revenue,
        "category" => $category,
        "error" => $error
    ]);
    header("Location: add-product.php?$params");
    exit;
}

// Insert into items only if no error
$sql2 = "INSERT INTO `items`(`name`, `details`, `quantity`, `price`, `brand`, `selling_price`, `revenue`,`category`, `image`) 
VALUES ('$name','$details','$quantity','$price','$brand','$selling_price','$revenue','$category','$uploadedFile')";

mysqli_query($conn, $sql2);
header("location:index.php?message=Create Succes");
?>
