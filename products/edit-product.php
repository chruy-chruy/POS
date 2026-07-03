<?php 
$page = 'Product List';
include "../db_conn.php";
include "../includes/head.php";
?>

<main>
    <a class="btn btn-secondary btn-sm mb-3" href="index.php">← Back</a>

    <?php 
    $id = $_GET['id'];
    $squery = mysqli_query($conn, "SELECT * FROM items WHERE item_number = '$id' LIMIT 1");
    $row = mysqli_fetch_assoc($squery);
    if ($row) {
    ?>

    <!-- Product Summary Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex align-items-center">
            <img src="../uploads/<?php echo $row['image'] ?: 'default.png'; ?>" 
                 alt="Product Image" 
                 class="rounded border me-3" 
                 style="width: 80px; height: 80px; object-fit: cover;">
            <div>
                <h5 class="mb-1"><?php echo $row['name']; ?></h5>
                <p class="mb-0 text-muted">Brand: <?php echo $row['brand']; ?></p>
                <small class="text-muted">Product ID: <?php echo $row['item_number']; ?></small>
            </div>
        </div>
    </div>

    <!-- Edit Product Form -->
    <div class="card shadow-sm border-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-primary text-white">
            <h5 class="m-0">Edit Product</h5>
        </div>

        <div class="card-body">
            <form class="row g-3" action="update.php?id=<?php echo $row['item_number'];?>" method="post" enctype="multipart/form-data">

                <div class="col-md-6">
                    <label class="form-label fw-bold">Item Name</label>
                    <input type="text" class="form-control" name="name" value="<?php echo $row['name']; ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Brand Name</label>
                    <input type="text" class="form-control" name="brand" value="<?php echo $row['brand']; ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Category</label>
                    <select class="form-select" name="category" required>
                        <option value="<?php echo $row['category']; ?>" selected hidden>
                            <?php echo $row['category']; ?>
                        </option>
                        <?php 
                        $sql = mysqli_query($conn, "SELECT * FROM category WHERE del_status != 'deleted'");
                        while ($category = mysqli_fetch_assoc($sql)) { ?>
                            <option value="<?php echo $category['name']; ?>"><?php echo $category['name']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Quantity</label>
                    <input type="number" class="form-control" name="quantity" value="<?php echo $row['quantity']; ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Price Per Unit</label>
                    <input type="number" step="0.01" class="form-control" name="price" value="<?php echo $row['price']; ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Selling Price</label>
                    <input type="number" step="0.01" class="form-control" name="selling_price" value="<?php echo $row['selling_price']; ?>" required>
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-bold">Product Description</label>
                    <textarea class="form-control" rows="6" name="details" required><?php echo $row['details']; ?></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Product Image</label>
                    <input type="file" class="form-control" name="image" accept="image/*" onchange="previewImage(event)">
                    <?php if (!empty($row['image'])) { ?>
                        <img id="preview" src="../uploads/<?php echo $row['image']; ?>" alt="Product Image" class="mt-3 rounded border" style="max-width:150px;">
                    <?php } else { ?>
                        <img id="preview" class="mt-3 rounded border" style="max-width:150px; display:none;">
                    <?php } ?>
                </div>

                <div class="card-footer bg-light py-3 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary px-4">Update</button>
                    <button type="button" class="btn btn-danger px-4" data-bs-toggle="modal" data-bs-target="#deleteModal">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <?php } else { echo "<p class='text-danger'>Product not found.</p>"; } ?>
</main>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">Delete Product</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <b><?php echo $row['name']; ?></b>?
            </div>
            <div class="modal-footer">
                <a href="delete.php?id=<?php echo $row['item_number']; ?>" class="btn btn-danger">Delete</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/script_product.js"></script>
<script>
function previewImage(event) {
    var preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = "block";
}
</script>
