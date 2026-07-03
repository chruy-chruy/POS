<?php 
$page = 'Settings';
include "../db_conn.php";
include "../includes/head.php";
?>

<main>
    <a class="btn btn-secondary btn-sm mb-3" href="index.php">← Back</a>

    <?php 
    $id = $_GET['id'];
    $squery = mysqli_query($conn, "SELECT * FROM settings WHERE id = '$id' LIMIT 1");
    $row = mysqli_fetch_assoc($squery);
    if ($row) {
    ?>

    <!-- Settings Summary Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex align-items-center">
            <img src="../uploads/<?php echo $row['image'] ?: 'default.png'; ?>" 
                 alt="Settings Image" 
                 class="rounded border me-3" 
                 style="width: 80px; height: 80px; object-fit: cover;">
            <div>
                <h5 class="mb-1"><?php echo $row['name']; ?></h5>
                <small class="text-muted">Settings ID: <?php echo $row['id']; ?></small>
            </div>
        </div>
    </div>

    <!-- Edit Settings Form -->
    <div class="card shadow-sm border-0">
        <div class="card-header py-3 bg-success text-white">
            <h5 class="m-0">Edit Settings</h5>
        </div>

        <div class="card-body">
            <form class="row g-3" 
                  action="update.php?id=<?php echo $row['id'];?>" 
                  method="post" 
                  enctype="multipart/form-data">

                <!-- Name -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Name</label>
                    <input readonly type="text" class="form-control" 
                           name="name" 
                           value="<?php echo $row['name']; ?>" 
                           required>
                </div>

<?php
$colorSettings = ['Background Color', 'Primary Color', 'Secondary Color'];
$isColor = in_array($row['name'], $colorSettings);
?>

<!-- DETAILS (ONLY FOR NON-COLOR SETTINGS) -->
<?php if (!$isColor) { ?>
    <div class="col-md-12">
        <label class="form-label fw-bold">Details</label>
        <textarea class="form-control" 
                  rows="5" 
                  name="details" 
                  required><?php echo $row['details']; ?></textarea>
    </div>
<?php } ?>

<!-- IMAGE OR COLOR -->
<div class="col-md-6">
    <label class="form-label fw-bold">
        <?php echo $isColor ? 'Select Color' : 'Upload Image'; ?>
    </label>

    <?php if ($isColor) { ?>
        <!-- 🎨 COLOR PICKER -->
        <input type="color" 
               class="form-control form-control-color" 
               name="details" 
               value="<?php echo !empty($row['details']) ? $row['details'] : '#ffffff'; ?>">

        <!-- Preview -->
        <div id="colorPreview" 
             style="width:50px; height:50px; border-radius:8px; margin-top:10px; background:<?php echo $row['details'] ?: '#ffffff'; ?>">
        </div>

    <?php } else { ?>
        <!-- 🖼 IMAGE -->
        <input type="file" 
               class="form-control" 
               name="image" 
               accept="image/*" 
               onchange="previewImage(event)">

        <?php if (!empty($row['image'])) { ?>
            <img id="preview" 
                 src="../uploads/<?php echo $row['image']; ?>" 
                 class="mt-3 rounded border" 
                 style="max-width:150px;">
        <?php } else { ?>
            <img id="preview" 
                 class="mt-3 rounded border" 
                 style="max-width:150px; display:none;">
        <?php } ?>
    <?php } ?>
</div>

                <!-- Buttons -->
                <div class="card-footer bg-light py-3 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-success px-4">Update</button>
                    <!-- <button type="button" class="btn btn-danger px-4" data-toggle="modal" data-target="#deleteModal">
                        Delete
                    </button> -->
                </div>
            </form>
        </div>
    </div>

    <?php } else { echo "<p class='text-danger'>Settings not found.</p>"; } ?>
</main>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Delete Settings</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <b><?php echo $row['name']; ?></b>?
            </div>
            <div class="modal-footer"> 
                <a href="delete-settings.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Preview Script -->
<script>
function previewImage(event) {
    var preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = "block";
}
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>