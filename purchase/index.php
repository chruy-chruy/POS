<?php 
$page = 'Inventory Report';
include "../db_conn.php";
date_default_timezone_set('Asia/Singapore');

if (isset($_GET['message'])) {
    $message = $_GET['message'];
    echo "<script type='text/javascript'>alert('$message');</script>";
}

// Date filter
if (isset($_GET['date_from']) && isset($_GET['date_to'])) {
    if ($_GET['date_to'] == null) {
        $date_from = $_GET['date_from'];
        $date_to = date("Y-m-d");
    } else {
        $date_from = $_GET['date_from'];
        $date_to = $_GET['date_to'];
    }
} else {
    $date_from = null;
    $date_to = null;
}

function asPesos($value) {
    if ($value < 0) return "-".asPesos(-$value);
    return number_format($value, 0);
}

// --- SUMMARY DATA ---
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT item_number) as count FROM product_sale"))['count'];

$total_qty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(quantity) as qty FROM product_sale"))['qty'];

$total_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_price) as total FROM product_sale"))['total'];

$low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM items WHERE quantity <= 5 AND del_status != 'deleted'"))['count'];

?>

<?php include "../includes/head.php"; ?>
<main>
    <div class="card shadow-sm border-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 fw-bold">📊 Inventory Report</h5>
            <div class="d-flex align-items-center">
                <!-- Date Filter -->
                <form action="index.php" method="get" class="d-flex align-items-center me-2">
                    <input type="date" class="form-control form-control-sm me-1" name="date_from" onchange="dateFilter()" value="<?php echo $date_from ?>">
                    <span class="mx-1">—</span>
                    <input type="date" class="form-control form-control-sm me-2" name="date_to" onchange="dateFilter()" value="<?php echo $date_to ?>">
                    <button hidden type="submit" id="submit"></button>
                </form>

                <!-- Print Button -->
                <form action="print.php" method="post" target="_blank">
                    <input type="hidden" name="date_from" value="<?php echo $date_from ?>">
                    <input type="hidden" name="date_to" value="<?php echo $date_to ?>">
                    <button class="btn btn-outline-primary btn-sm shadow-sm">🖨️ Print</button>
                </form>
            </div>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 rounded-lg text-center p-3 bg-light">
                        <h6 class="text-muted">Total Products</h6>
                        <h4 class="text-primary fw-bold"><?php echo $total_products; ?></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 rounded-lg text-center p-3 bg-light">
                        <h6 class="text-muted">Total Quantity Sold</h6>
                        <h4 class="text-success fw-bold"><?php echo $total_qty ?: 0; ?></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 rounded-lg text-center p-3 bg-light">
                        <h6 class="text-muted">Total Sales</h6>
                        <h4 class="text-info fw-bold">₱<?php echo asPesos($total_sales ?: 0); ?></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 rounded-lg text-center p-3 bg-light">
                        <h6 class="text-muted">Low Stock Items</h6>
                        <h4 class="text-danger fw-bold"><?php echo $low_stock; ?></h4>
                    </div>
                </div>
            </div>

            <!-- PRODUCT TABLE -->
            <table id="table" class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Product</th>
                        <th>Code</th>
                        <th>Qty</th>
                        <th>Selling Price</th>
                        <th>Total Price</th>
                        <th>Date</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php  
                    if ($date_from && $date_to) {
                        $squery = mysqli_query($conn,"SELECT * FROM product_sale WHERE created_at >= '$date_from' and created_at <= '$date_to 23:59:59'");
                    } else {
                        $squery = mysqli_query($conn,"SELECT * FROM product_sale");
                    }

                    while ($row = mysqli_fetch_array($squery)) { ?>
                        <tr>
                            <td class="text-center fw-bold"><?php echo $row['product_sale_number'] ?></td>
                            <td><?php echo $row['product_name'] ?></td>
                            <td><?php echo $row['item_number'] ?></td>
                            <td><span class="badge bg-secondary"><?php echo $row['quantity'] ?></span></td>
                            <td>₱<?php echo asPesos($row['price']) ?></td>
                            <td class="fw-semibold">₱<?php echo asPesos($row['total_price']) ?></td>
                            <td><span class="badge bg-light text-dark"><?php echo date("M j, Y g:i A", strtotime($row['created_at'])) ?></span></td>
                            <td class="text-center">
                                <button class="btn btn-outline-primary btn-sm" data-toggle="modal"
                                    data-target="#view_<?php echo $row['product_sale_number'] ?>">
                                    View
                                </button>
                            </td>
                        </tr>
                        <?php include "modal-view.php"; ?>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>

<script>
function dateFilter() {
    document.getElementById("submit").click()
}
</script>
<script src="../assets/js/table.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
