<?php
$page = 'POS'; ?>
<?php include '../includes/head.php';
  include "../db_conn.php"; 
  function asPesos($value) {
    if ($value<0) return "-".asPesos(-$value);
    return '₱' . number_format($value, 2);
    } 
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

<style>
    /* Product Buttons */
    .products.button1 {
        width: 100%;
        background: #f8f9fa;
        border: 2px solid #dee2e6;
        border-radius: 12px;
        cursor: pointer;
        transition: 0.3s ease-in-out;
        padding: 15px;
    }
    .products.button1:hover {
        background: #007bff;
        color: #fff;
        transform: scale(1.03);
        border-color: #007bff;
    }

    /* Product Text */
    .products_list {
        font-weight: bold;
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        text-align: center;
    }

    /* Search & Category */
    .searchp {
        border: 1px solid #ced4da;
        border-radius: 8px;
        padding: 5px 10px;
        margin-left: 15px;
        outline: none;
    }
    .searchp:focus {
        border-color: #007bff;
        box-shadow: 0 0 3px rgba(0,123,255,0.5);
    }
    .category {
        border: 1px solid #ced4da;
        border-radius: 8px;
        padding: 5px 10px;
        outline: none;
    }

    /* Table */
    table.table th {
        background: #f1f3f5;
        font-weight: bold;
    }
    table.table td {
        vertical-align: middle;
    }

    /* Footer */
    .footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8f9fa;
        border-top: 1px solid #dee2e6;
        border-radius: 0 0 10px 10px;
        margin-top: 10px;
    }
    .footer button {
        margin-left: 10px;
        border-radius: 8px;
    }

    /* Alert Box */
    .alert-boxs {
        padding: 10px 15px;
        border-radius: 6px;
        font-weight: bold;
        color: #fff;
        margin: 10px 0;
        display: none;
    }
    .success_alert {
        background: #28a745;
    }
</style>

<main>
    <div style="position:absolute"><span id="datetime"></span></div>
    <script src="../assets/js/time.js"></script>

    <?php 
    if (isset($_GET['message'])) {
     $message = $_GET['message']; ?>
    <div class="alert-boxs success_alert"><?php echo $message ?></div>
    <script>$("div.success_alert").fadeIn(300).delay(2000).fadeOut(400);</script>
    <?php } ?>

    <?php 
    if (isset($_GET['error'])) {
     $message = $_GET['error']; ?>
    <div class="alert-boxs" style="background:red;"><?php echo $message ?></div>
    <script>$("div.alert-boxs").fadeIn(300).delay(2000).fadeOut(400);</script>
    <?php } ?>
    
    <div class="row mt-4 g-3">
        <!-- ✅ Products Section -->
        <div class="col-lg-7 col-md-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex flex-wrap align-items-center gap-2">
    <span style="font-weight: bold; font-size:20px;">📦 Products</span>
    <input class="form-control form-control-sm flex-grow-1" 
           type="text" id="searchp" 
           placeholder="🔎 Search product..." 
           style="min-width: 150px; max-width: 300px; border-radius: 8px;">
</div>

                    <div>
                        <form action="index.php" class="m-0">
                            <select class="form-select form-select-sm" name="category" id="select_category"
                                style="max-width:200px; border-radius:8px; font-weight:bold; color:green;">
                                <?php if (isset($_GET['category'])) { 
                                    $category = $_GET['category']; ?>
                                    <option hidden selected disabled value=""><?php echo $category ?></option>
                                <?php } else { ?>
                                    <option hidden selected disabled value="">All</option>
                                <?php } ?>
                                <option value="All">All</option>
                                <?php 
                                $squery = mysqli_query($conn, "SELECT * from category Where del_status != 'deleted'");
                                while ($row = mysqli_fetch_array($squery)) { ?>
                                    <option value="<?php echo $row['name'] ?>"><?php echo $row['name'] ?></option>
                                <?php } ?>
                            </select>
                            <input hidden type="submit" id="submit_category">
                        </form>
                        <script>
                        $(document).ready(function() {
                            $("#select_category").change(function() {
                                document.getElementById("submit_category").click()
                            });
                        });
                        </script>
                    </div>
                </div>

                <div class="card-body" style="height: 345px; overflow:auto;">
                    <div class="row g-3 mb-3">
                        <?php
                        if (isset($_GET['category'])) {
                            $category = $_GET['category'];
                            if($category == 'All'){
                                $squery = mysqli_query($conn,"SELECT * FROM items WHERE del_status != 'deleted'");
                            } else {
                                $squery = mysqli_query($conn,"SELECT * FROM items WHERE category = '$category' AND del_status != 'deleted'");
                            }
                        } else {
                            $squery = mysqli_query($conn,"SELECT * FROM items WHERE del_status != 'deleted'");
                        }

                        while ($row = mysqli_fetch_array($squery)){ ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 products_list">
                            <div class="card h-100 shadow-sm border-0">
                                <button class="products button1 w-100 h-100 p-0 border-0 bg-transparent" 
                                        data-toggle="modal" data-target="#edit_<?php echo $row['item_number'];?>">
                                    <div class="card-body text-center">
                                        <img src="../uploads/<?php echo $row['image']; ?>" 
                                             alt="<?php echo $row['name'];?>" 
                                             class="img-fluid mb-2" 
                                             style="height:120px; object-fit:contain;">
                                        <div class="fw-semibold" style="font-size:15px; color:#333;">
                                            <?php echo $row['name'];?>
                                        </div>
                                        <div class="text-success fw-bold" style="font-size:14px;">
                                            ₱<?php echo number_format($row['price'], 2);?>
                                        </div>
                                    </div>
                                </button>
                                <?php include "modal-product.php"; ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ✅ Cart Section -->
        <div class="col-lg-5 col-md-12">
            <div class="card shadow-sm">
                <div class="card-header text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">🛒 POS Cart</h5>
                </div>
                <div class="card-body" style="height: 345px; overflow:auto;">
                    <table class="table table-hover align-middle">
                        <thead class="table-success">
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $grandTotal = 0;
                            $squery = mysqli_query($conn,"SELECT * from pos");
                            while ($row = mysqli_fetch_array($squery)) { 
                                $grandTotal += $row['total_price']; ?>
                                <tr>
                                    <td><?php echo $row['product_name']; ?></td>
                                    <td class="text-center"><?php echo $row['quantity']; ?></td>
                                    <td class="text-center"><?php echo asPesos($row['price']); ?></td>
                                    <td class="text-center fw-bold"><?php echo asPesos($row['total_price']); ?></td>
                                    <td class="text-center">
                                        <a href="" data-toggle="modal" data-target="#edit_<?php echo $row['pos_id']; ?>"><i class="fa-regular fa-pen-to-square" style="color: #052c6b;"></i></a>
                                        <a href="" data-toggle="modal" data-target="#delete_<?php echo $row['pos_id']; ?>"><i class="fa-solid fa-trash" style="color: #d3523c;"></i></a>
                                    </td>
                                </tr>
                                <?php include "modal-delete.php"; ?>
                                <?php include "modal-edit.php"; ?>
                            <?php } ?>
                            <?php if(mysqli_num_rows($squery) == 0){ ?>
                                <tr><td colspan="5" class="text-center text-muted">🛍 Cart is empty</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center bg-light">
                    <h5 class="mb-0 fw-bold">Total: <?php echo asPesos($grandTotal); ?></h5>
                    <?php if($grandTotal > 0) { ?>
                        <button type="submit" class="btn btn-success fw-bold" data-toggle="modal" data-target="#order">Checkout</button>
                    <?php } else { ?>
                        <button type="submit" class="btn btn-success fw-bold" disabled>Checkout</button>
                    <?php } ?>
                    <?php include "modal-order.php"; ?>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>

<!-- 🔎 Search Script -->
<script>
$("#searchp").on("keyup", function () {
  var seterm = $(this).val().toLowerCase();
  $(".products_list").each(function () {
    let match = $(this).text().toLowerCase().indexOf(seterm) > -1;
    $(this).closest(".col-lg-3, .col-md-4, .col-sm-6").toggle(match);
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
