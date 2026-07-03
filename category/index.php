<?php 
$page = 'Category';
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
            <h5 class="m-0 fw-bold">📂 Categories</h5>
            <a class="btn btn-primary btn-sm shadow-sm" href="add.php">
                ➕ Add Category
            </a>
        </div>

        <div class="card-body">
            <table id="table" class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Icon</th>
                        <th>Name</th>
                        <th>Date Created</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = mysqli_query($conn, "SELECT * FROM category WHERE del_status != 'deleted' ORDER BY created_at DESC");
                        while ($row = mysqli_fetch_array($sql)) {
                    ?>
                    <tr>
                        <td class="text-center fw-bold"><?php echo $row['category_id'] ?></td>
                        
                        <!-- Category Icon -->
                        <td style="font-size: 1.5rem;"><?php echo $row['icon'] ?? "📦"; ?></td>
                        
                        <!-- Category Name -->
                        <td>
                            <span class="fw-semibold"><?php echo $row['name'] ?></span>
                        </td>
                        
                        <!-- Created Date -->
                        <td>
                            <span class="badge bg-secondary">
                                <?php echo date("M d, Y", strtotime($row['created_at'])); ?>
                            </span>
                        </td>
                        
                        <!-- Actions -->
                        <td class="text-center">
                            <a href="edit.php?id=<?php echo $row['category_id'] ?>" class="btn btn-outline-primary btn-sm me-1">
                                ✏️ Edit
                            </a>
                            <a href="delete.php?id=<?php echo $row['category_id'] ?>" 
                               onclick="return confirm('Are you sure you want to delete this category?');"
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
