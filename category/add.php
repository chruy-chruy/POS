<?php 
$page = 'Category';
include "../db_conn.php";
?>

<?php include "../includes/head.php";?>

<main>
    <a class="btn btn-secondary btn-sm mb-3" href="index.php">Back</a>

    <div class="card col-lg-5 col-md-12">
        <div class="card-body">
            <form class="row g-3" action="create.php" method="post">
                
                <!-- Category Name -->
                <div class="col-6">
                    <label class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>

                <!-- Preselect Icon -->
                <div class="col-6">
                    <label class="form-label">Category Icon (Choose or Enter)</label>
                    <select class="form-control mb-2" name="icon_select" onchange="document.getElementById('icon_input').value=this.value">
                        <option disabled selected value="">-- Select an Icon --</option>
                        <option value="📱">📱 Phone Cases</option>
                        <option value="🔋">🔋 Power Banks</option>
                        <option value="🎧">🎧 Headphones</option>
                        <option value="🔌">🔌 Cables</option>
                        <option value="📷">📷 Lens & Accessories</option>
                        <option value="🖼️">🖼️ Screen Protectors</option>
                        <option value="🎮">🎮 Gaming Accessories</option>
                        <option value="📦">📦 Others</option>
                    </select>
                    
                    <!-- Input for custom icon -->
                    <input type="text" class="form-control" id="icon_input" name="icon" placeholder="Or type/paste an icon here (e.g. 🎁)">
                    <small class="text-muted">
                        💡 Tip: You can copy more icons from 
                        <a href="https://emojicombos.com/" target="_blank">emojicombos.com</a>.
                    </small>
                </div>

            </div>

            <div class="card-footer py-3 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
            </div>
    </div>
</main>
</body>
</html>
