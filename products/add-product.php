<?php 
$page = 'Product List';
include "../db_conn.php";

// Capture params if available
$supplier     = isset($_GET['supplier']) ? $_GET['supplier'] : "";
$name         = isset($_GET['name']) ? $_GET['name'] : "";
$brand        = isset($_GET['brand']) ? $_GET['brand'] : "";
$category     = isset($_GET['category']) ? $_GET['category'] : "";
$quantity     = isset($_GET['quantity']) ? $_GET['quantity'] : "";
$price        = isset($_GET['price']) ? $_GET['price'] : "";
$selling_price= isset($_GET['selling_price']) ? $_GET['selling_price'] : "";
$revenue      = isset($_GET['revenue']) ? $_GET['revenue'] : "";
$details      = isset($_GET['details']) ? $_GET['details'] : "";
$error        = isset($_GET['error']) ? $_GET['error'] : "";
?>

<?php include "../includes/head.php";?>

<main>
    <a class="btn btn-outline-secondary btn-sm mb-3" href="index.php">
        ← Back to Products
    </a>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="m-0"><i class="fas fa-plus-circle me-2"></i> Add New Product</h5>
        </div>

        <div class="card-body">
            <?php if($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form class="row g-4" action="create.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="supplier" value="<?php echo htmlspecialchars($supplier); ?>">

                <!-- Product Name -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Product Name</label>
                    <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($name); ?>" placeholder="e.g. Wireless Headphones" required>
                </div>

                <!-- Brand -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Brand</label>
                    <input type="text" class="form-control" name="brand" value="<?php echo htmlspecialchars($brand); ?>" placeholder="e.g. Sony" required>
                </div>

                <!-- Category -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Category</label>
                    <select class="form-select" name="category" required>
                        <option disabled hidden value="" <?php echo ($category == "" ? "selected" : ""); ?>>Select category...</option>
                        <?php 
                        $squery = mysqli_query($conn, "SELECT * FROM category WHERE del_status != 'deleted'");
                        while ($row = mysqli_fetch_array($squery)) {
                            $selected = ($category == $row['name']) ? "selected" : "";
                        ?>
                            <option value="<?php echo $row['name'] ?>" <?php echo $selected; ?>><?php echo $row['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Quantity -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Quantity</label>
                    <input type="number" class="form-control" name="quantity" value="<?php echo htmlspecialchars($quantity); ?>" placeholder="0" required>
                </div>

                <!-- Price -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Price Per Unit</label>
                    <input type="number" step="0.01" class="form-control" name="price" value="<?php echo htmlspecialchars($price); ?>" placeholder="0.00" required>
                </div>

                <!-- Selling Price -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Selling Price</label>
                    <input type="number" step="0.01" class="form-control" name="selling_price" value="<?php echo htmlspecialchars($selling_price); ?>" placeholder="0.00" required>
                </div>

                <input type="hidden" name="revenue" value="<?php echo htmlspecialchars($revenue); ?>">

                <!-- Description -->
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Product Description</label>
                    <textarea class="form-control" rows="4" name="details" placeholder="Write a short description..." required><?php echo htmlspecialchars($details); ?></textarea>
                </div>

                <!-- Image Upload -->
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Upload Product Image</label>
                    <input type="file" class="form-control" id="product_file" name="product_file" accept="image/*" onchange="previewImage(event)">
                    <small class="text-muted">Allowed formats: JPG, PNG, GIF (Max: 2MB)</small>
                    <div class="mt-3">
                        <img id="preview" src="" alt="Image Preview" class="img-thumbnail rounded" style="max-width:200px; display:none;">
                    </div>
                </div>
        </div>

        <div class="card-footer bg-light d-flex justify-content-end">
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-2"></i> Save Product
            </button>
            </form>
        </div>
    </div>
</main>

</body>
</html>

<script src="../assets/js/script_product.js"></script>
<script src="../assets/js/table.js"></script>

<script>
// Preview selected image
function previewImage(event) {
    const preview = document.getElementById('preview');
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.style.display = 'block';
            preview.src = e.target.result;
        }
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
        preview.src = "";
    }
}
</script>
