<?php 
$page = 'Category';
include "../db_conn.php";
?>

<?php include "../includes/head.php";?>

<main>
    <a class="btn btn-secondary btn-sm mb-3" href="index.php">Back</a>

    <div class="card col-md-12">
        <div class="card-body">
            <form class="row g-3" action="update.php" method="post">
                <?php 
                $id = $_GET['id'];
                $squery = mysqli_query($conn, "SELECT * FROM category WHERE category_id = $id");
                while ($row = mysqli_fetch_array($squery)) {
                ?>
                
                <!-- Category Name -->
                <div class="col-6">
                    <label class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="<?php echo $row['name'] ?>" required>
                    <input type="hidden" class="form-control" id="id" name="id" 
                           value="<?php echo $row['category_id'] ?>" required>
                </div>

                <!-- Icon Selection + Input -->
<div class="col-6">
    <label class="form-label">Category Icon</label>

    <select class="form-control mb-2" name="icon_select"
        onchange="document.getElementById('icon_input').value=this.value">

        <option disabled selected>-- Select Motor Shop Icon --</option>

        <!-- Motor Parts -->
        <option value="🏍️">🏍️ Motorcycle</option>
        <option value="🛠️">🛠️ Tools & Repair</option>
        <option value="⚙️">⚙️ Engine Parts</option>
        <option value="🔧">🔧 Spare Parts</option>

        <!-- Accessories -->
        <option value="🪖">🪖 Helmets</option>
        <option value="🧤">🧤 Gloves</option>
        <option value="🧥">🧥 Riding Jacket</option>
        <option value="👓">👓 Goggles</option>

        <!-- Electrical / Mods -->
        <option value="🔋">🔋 Battery</option>
        <option value="💡">💡 Lights</option>
        <option value="🔌">🔌 Wiring / Cables</option>
        <option value="📟">📟 Digital Accessories</option>

        <!-- General -->
        <option value="📦">📦 Others</option>
    </select>

    <input type="text" class="form-control" id="icon_input" name="icon"
           value="<?php echo $row['icon'] ?>"
           placeholder="Or type/paste custom icon">

    <small class="text-muted"> 💡 Tip: You can copy more icons from <a href="https://emojicombos.com/" target="_blank">emojicombos.com</a>. </small>
</div>
                </div>

                <?php } ?>
            </div>

           <div class="col-12">
        <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="delete.php?id=<?php echo $id ?>"
               onclick="return confirm('Are you sure?');"
               class="btn btn-danger">
                Delete
            </a>
        </div>
    </div>
</form>
    </div>
</main>
</body>
</html>
