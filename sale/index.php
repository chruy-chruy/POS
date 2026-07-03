<?php 
$page = 'Sale Transaction';
include "../db_conn.php";
date_default_timezone_set('Asia/Singapore');

if(isset($_GET['message'])){
    $message = $_GET['message'];
    echo "<script type='text/javascript'>alert('$message');</script>";
}

if(isset($_GET['date_from']) && isset($_GET['date_to'])){
    $date_from = $_GET['date_from'];
    $date_to = $_GET['date_to'] ?: date("Y-m-d");
}else{
    $date_from = null;
    $date_to = null;
}

function asPesos($value) {
    if ($value < 0) return "-".asPesos(-$value);
    return number_format($value, 0);
}
?>

<?php include "../includes/head.php"; ?>

<main>
    <div class="card shadow-sm border-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 fw-bold">🧾 Sale Transactions</h5>

            <!-- Date Filter -->
            <form action="index.php" class="d-flex align-items-center gap-2">
                <input type="date" name="date_from" onchange="this.form.submit()" 
                       value="<?php echo $date_from; ?>" class="form-control form-control-sm">
                <span class="mx-1">—</span>
                <input type="date" name="date_to" onchange="this.form.submit()" 
                       value="<?php echo $date_to; ?>" class="form-control form-control-sm">
            </form>

            <!-- Print Button -->
            <form action="print.php" method="post" target="_blank">
                <input type="hidden" name="date_from" value="<?php echo $date_from; ?>">
                <input type="hidden" name="date_to" value="<?php echo $date_to; ?>">
                <button class="btn btn-outline-primary btn-sm shadow-sm">
                    🖨️ Print
                </button>
            </form>
        </div>

        <div class="card-body">
            <table id="table" class="table table-hover align-middle" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th>Transaction No.</th>
                        <th>Customer</th>
                        <th>Total Price</th>
                        <th>Date</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if($date_from && $date_to){
                        $squery = mysqli_query($conn, 
                            "SELECT * FROM sale_transaction 
                             WHERE created_at BETWEEN '$date_from' AND '$date_to 23:59:59.999' 
                             ORDER BY created_at DESC");
                    } else {
                        $squery = mysqli_query($conn, 
                            "SELECT * FROM sale_transaction ORDER BY created_at DESC");
                    }

                    while ($row = mysqli_fetch_array($squery)) { ?>
                        <tr>
                            <td class="fw-bold"><?php echo $row['transaction_no'] ?></td>
                            <td><?php echo $row['customer_name'] ?></td>
                            <td><span class="badge bg-success">₱<?php echo asPesos($row['total']) ?></span></td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?php echo date("M d, Y g:i A", strtotime($row["created_at"])); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn btn-outline-secondary btn-sm" 
                                    data-toggle="modal" data-target="#view_<?php echo $row['transaction_no'] ?>">
                                    View
                                </div>
                            </td>
                        </tr>
                        <?php include "modal-view.php"; ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="../assets/js/table.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
