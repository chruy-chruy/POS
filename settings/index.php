<?php 
$page = 'Settings';
include "../db_conn.php";
include "../includes/head.php";

if(isset($_GET['message'])){
    $message = $_GET['message'];
    echo "<script type='text/javascript'>alert('$message');</script>";
}
?>
<?php
$primary = '#f8f9fa'; // default fallback
$secondary = '#e9ecef';

$getColors = mysqli_query($conn, "SELECT name, details FROM settings 
                                 WHERE name IN ('Primary Color','Secondary Color')");

while($c = mysqli_fetch_assoc($getColors)){
    if($c['name'] == 'Primary Color'){
        $primary = $c['details'];
    }
    if($c['name'] == 'Secondary Color'){
        $secondary = $c['details'];
    }
}
?>
<main>
    <div class="card shadow-sm border-0">
        
        <!-- Header -->
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 fw-bold">⚙️ Settings</h5>
            <!-- <a class="btn btn-primary btn-sm shadow-sm" href="add-settings.php"> -->
                <!-- ➕ Add Settings -->
            <!-- </a> -->
        </div>

        <!-- Body -->
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Details</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = mysqli_query($conn, "SELECT * FROM settings ORDER BY id DESC");
                        while ($row = mysqli_fetch_array($sql)) {
                    ?>
                    <tr>
                        <!-- ID -->
                        <td class="text-center fw-bold">
                            <?php echo $row['id']; ?>
                        </td>

                        <!-- Image -->
<td>
    <?php
    $imgBg = '#f8f9fa'; // default background

    if ($row['name'] == 'Primary Color' || $row['name'] == 'Secondary Color') {
        $imgBg = $row['details'];
    }
    ?>

    <div style="
        background: <?php echo $imgBg; ?>;
        padding: 6px;
        border-radius: 10px;
        display: inline-block;
    ">
        <img src="../uploads/<?php echo $row['image'] ?: 'default.png'; ?>" 
             style="width:50px; height:50px; object-fit:cover; border-radius:8px;">
    </div>
</td>

                        <!-- Name -->
                        <td>
                            <span class="fw-semibold">
                                <?php echo $row['name']; ?>
                            </span>
                        </td>

                        <!-- Details -->
                        <td>
                            <span class="text-muted">
                                <?php echo $row['details']; ?>
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="text-center">
                            <a href="edit-settings.php?id=<?php echo $row['id']; ?>" 
                               class="btn btn-outline-primary btn-sm me-1">
                                ✏️ Edit
                            </a>

                            <!-- <a href="delete-settings.php?id=<?php echo $row['id']; ?>"  
                               onclick="return confirm('Are you sure you want to delete this setting?');"
                               class="btn btn-outline-danger btn-sm">
                                🗑️ Delete
                            </a>-->
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <!-- Empty State -->
            <?php if(mysqli_num_rows($sql) == 0){ ?>
                <div class="text-center text-muted py-4">
                    ⚙️ No settings found
                </div>
            <?php } ?>
        </div>
    </div>
</main>

<!-- JS -->
<script src="../assets/js/table.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>