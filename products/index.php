<?php 
$page = 'Product';
include "../db_conn.php";
include "../includes/head.php";

if(isset($_GET['message'])){
    $message = $_GET['message'];
    echo "<script type='text/javascript'>alert('$message');</script>";
}
?>

<main>
    <div class="card shadow-sm border-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 fw-bold">📦 Products</h5>
            <a class="btn btn-primary btn-sm shadow-sm" href="add-product.php">
                ➕ Add Product
            </a>
        </div>

        <div class="card-body">
            <table id="table" class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Stocks</th>
                        <th>Cost</th>
                        <th>Selling Price</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = mysqli_query($conn, "SELECT * FROM items WHERE del_status != 'deleted' ORDER BY item_number DESC");
                        while ($row = mysqli_fetch_array($sql)) {
                    ?>
                    <tr <?php if ($row['quantity'] <= 0) { echo "style='color:#ff5b5b; background:#fff9f9;'"; } ?>>
                        <!-- Product ID -->
                        <td class="text-center fw-bold"><?php echo $row['item_number']; ?></td>
                        
                        <!-- Product Image -->
                        <td>
                            <img src="../uploads/<?php echo $row['image'] ?? 'default.png'; ?>" 
                                 alt="Product" 
                                 class="rounded border" 
                                 style="width:40px; height:40px; object-fit:cover;">
                        </td>
                        
                        <!-- Product Name -->
                        <td>
                            <span class="fw-semibold"><?php echo $row['name']; ?></span>
                        </td>

                        <!-- Product Brand -->
                        <td><?php echo $row['brand']; ?></td>

                        <!-- Stocks -->
                        <td>
                            <?php if ($row['quantity'] <= 0) { ?>
                                <span class="badge bg-danger">Out of Stock</span>
                            <?php } else { ?>
                                <span class="badge bg-success"><?php echo $row['quantity']; ?></span>
                            <?php } ?>
                        </td>

                        <!-- Cost -->
                        <td>₱<?php echo number_format($row['price'], 2); ?></td>

                        <!-- Selling Price -->
                        <td>₱<?php echo number_format($row['selling_price'], 2); ?></td>

                        <!-- Actions -->
                        <td class="text-center">
                            <a href="edit-product.php?id=<?php echo $row['item_number']; ?>" class="btn btn-outline-primary btn-sm me-1">
                                ✏️ Edit
                            </a>
                            <a href="delete-product.php?id=<?php echo $row['item_number']; ?>" 
                               onclick="return confirm('Are you sure you want to delete this product?');"
                               class="btn btn-outline-danger btn-sm">
                                🗑️ Delete
                            </a>
                        </td>
                    </tr> 
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- JS -->
<script src="../assets/js/table.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
