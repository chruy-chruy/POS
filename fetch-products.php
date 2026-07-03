<?php
include 'db_conn.php';

$category = $_POST['category'];

if($category == "All"){
    $sql = mysqli_query($conn,"SELECT * FROM items WHERE del_status != 'deleted'");
} else {
    $sql = mysqli_query($conn,"SELECT * FROM items 
                              WHERE category = '$category' 
                              AND del_status != 'deleted'");
}

while($row = mysqli_fetch_assoc($sql)){
?>
<article class="card">
  <div class="thumb">
    <?php if (!empty($row['image'])) { ?>
      <img src="uploads/<?php echo $row['image']; ?>" class="product-img">
    <?php } else { ?>
      No Image
    <?php } ?>
  </div>

  <div class="content">
    <div class="title"><?php echo $row['name']; ?></div>
    <div class="price">₱<?php echo $row['price']; ?></div>
  </div>

  <!-- <button class="btn">Add to Cart</button> -->
</article>
<?php } ?>