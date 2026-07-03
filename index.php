<?php
$page = 'Store';
include 'db_conn.php';
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    echo "<script type='text/javascript'>alert('$message');</script>";
}
?>
 <?php
$settings = mysqli_query($conn, "SELECT * FROM settings Where id = 1");
$setting = mysqli_fetch_assoc($settings);

// fallback if empty
$logo = !empty($setting['image']) ? $setting['image'] : 'default.png';

$settings2 = mysqli_query($conn, "SELECT * FROM settings Where id = 3");
$setting2 = mysqli_fetch_assoc($settings2);

// fallback if empty
$name = !empty($setting2['details']) ? $setting2['details'] : 'Your Company';
?>

<!-- color -->

<?php
$primaryColor = '#e7e7e7'; // default
$secondaryColor = '#35393d'; // default

$getColors = mysqli_query($conn, "SELECT name, details FROM settings 
                                 WHERE name IN ('Primary Color','Secondary Color')");

while($color = mysqli_fetch_assoc($getColors)){
    if($color['name'] == 'Primary Color'){
        $primaryColor = $color['details'];
    }
    if($color['name'] == 'Secondary Color'){
        $secondaryColor = $color['details'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?php echo $name; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root{
      --primary:<?php echo $primaryColor; ?>; /* Blue theme */
      --primary-dark:#0056b3;
      --text:#222;
      --muted:#666;
      --bg:#fafafa;
      --card:#fff;
      --chip:#f2f8ff;
      --border:#eee;
      --shadow:0 2px 10px rgba(0,0,0,.05);
      --radius:14px;
    }
    *{box-sizing:border-box}
    body{
      margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Inter,Arial,sans-serif;
      color:var(--text); background:var(--bg);
    }

    /* Top promo strip */
    .promo{
      background:var(--primary); color:#fff; font-size:.9rem; text-align:center;
      padding:.5rem .75rem;
    }

    /* Header: logo + search + icons */
    header{
      background:#fff; box-shadow:var(--shadow);
      position:sticky; top:0; z-index:10;
    }
    .header-inner{
      max-width:1200px; margin:0 auto; padding:1rem .75rem;
      display:grid; grid-template-columns:220px 1fr 160px; gap:1rem; align-items:center;
    }
    .logo{
      display:flex; align-items:center; gap:.5rem; font-weight:800; color:var(--primary);
      font-size:1.2rem;
    }
 .logo-badge{
    width: 50px;
    height: 50px;

    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden; /* IMPORTANT */
    flex-shrink: 0;
}

.logo-badge img{
    width: 100%;
    height: 100%;
    object-fit: cover; /* keeps image clean */
}
    .search{
      display:flex; gap:.5rem;
    }
    .search input{
      flex:1; padding:.75rem .9rem; border:1px solid var(--border); border-radius:999px;
      outline:none;
    }
    .search button{
      padding:.75rem 1rem; border:none; border-radius:999px; background:var(--primary); color:#fff; cursor:pointer;
    }
    .icons{
      display:flex; justify-content:flex-end; gap:.75rem;
    }
    .icon-btn{
      background:var(--chip); border:1px solid var(--border); border-radius:999px; padding:.6rem .9rem; cursor:pointer;
    }

    /* Category tiles */
    .cats{
      max-width:1200px; margin:1rem auto; padding:0 .75rem;
    }
    .section-title{
      margin:.25rem 0 .75rem; padding-left:.25rem; font-weight:700;
    }
    .cat-grid{
      display:grid; grid-template-columns:repeat(8,1fr); gap:.75rem;
    }
    .cat{
      background:#fff; border-radius:12px; padding:.9rem; text-align:center; box-shadow:var(--shadow);
    }
    .cat .pico{
      width:56px; height:56px; border-radius:50%; margin:0 auto .5rem; background:linear-gradient(135deg,#e0f0ff,#b3daff);
      display:grid; place-items:center; font-weight:700; color:var(--primary);
    }
    .cat span{ font-size:.9rem; color:#333; }

    /* Product grid */
    .products{
      max-width:1200px; margin:1rem auto 2rem; padding:0 .75rem;
    }
    .grid{
      display:grid; grid-template-columns:repeat(6,1fr); gap:.9rem;
    }
    .card{
      background:var(--card); border-radius:12px; box-shadow:var(--shadow); overflow:hidden; display:flex; flex-direction:column;
      border:1px solid var(--border);
    }
    .thumb{
      aspect-ratio:1/1; background:linear-gradient(135deg,#f7f7f7,#ececec); display:grid; place-items:center; color:#bbb; font-size:.9rem;
    }
    .content{ padding:.75rem; display:grid; gap:.35rem; }
    .title{ font-size:.95rem; line-height:1.3; min-height:2.4em; }
    .price{ color:var(--primary); font-weight:800; }
    .meta{ color:var(--muted); font-size:.85rem; }
    .btn{
      margin:.5rem .75rem .9rem; padding:.55rem .7rem; border:none; border-radius:8px; background:var(--primary); color:#fff; cursor:pointer;
    }
    .btn:hover{ background:var(--primary-dark); }

    /* Footer */
    footer{
      background:#fff; border-top:1px solid var(--border); color:var(--muted);
    }
    .footer-inner{
      max-width:1200px; margin:0 auto; padding:1.25rem .75rem; display:flex; justify-content:space-between; flex-wrap:wrap; gap:1rem;
    }

    /* Responsive */
    @media (max-width:1100px){
      .grid{ grid-template-columns:repeat(4,1fr); }
      .cat-grid{ grid-template-columns:repeat(6,1fr); }
    }
    @media (max-width:768px){
      .header-inner{ grid-template-columns:1fr; gap:.75rem; }
      .icons{ justify-content:flex-start; }
      .grid{ grid-template-columns:repeat(2,1fr); }
      .cat-grid{ grid-template-columns:repeat(4,1fr); }
    }
    .thumb img.product-img {
  width: 100%;
  height: 200px;
  object-fit: contain;   /* keeps full image inside */
  display: block;
}

.cat{
  cursor:pointer;
  transition:0.2s;
}

.cat:hover{
  transform:scale(1.05);
}

.active-cat{
  background:var(--primary);
  color:#fff;
  border-radius:12px;
}
.active-cat .pico{
  background:#fff;
  color:var(--primary);
}

  </style>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

  <div class="promo">Free Shipping Vouchers • Big Brand Sale • Flash Deals Every Hour</div>

  <header>
    <div class="header-inner">
      <div class="logo">
    <div class="logo-badge">
        <img src="uploads/<?php echo $logo; ?>" alt="Logo">
    </div>
    <div><?php echo $name; ?></div>
</div>

      <div class="search">
        <input type="search" placeholder="Search products, brands and shops">
        <button>Search</button>
      </div>

      <div class="icons">
        <!-- <button class="icon-btn">Account</button>
        <button class="icon-btn">Cart</button> -->
      </div>
    </div>
  </header>

 <section class="cats">
  <h3 class="section-title">Categories</h3>

  <div class="cat-grid">

    <!-- ALL -->
    <div class="cat active-cat" data-category="All">
      <div class="pico">📦</div>
      <span>All</span>
    </div>

    <?php
    $catQuery = mysqli_query($conn, "SELECT * FROM category WHERE del_status != 'deleted'");
    while($cat = mysqli_fetch_assoc($catQuery)){
    ?>
      <div class="cat" data-category="<?php echo $cat['name']; ?>">
        <div class="pico"><?php echo $cat['icon']; ?></div>
        <span><?php echo $cat['name']; ?></span>
      </div>
    <?php } ?>

  </div>
</section>

<section class="products">
  <h3 class="section-title">Product List</h3>

  <div class="grid" id="productGrid">

    <?php
    $squery = mysqli_query($conn,"SELECT * from items WHERE del_status != 'deleted'");
    while ($row = mysqli_fetch_array($squery)) {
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

  </div>
</section>

  <footer>
    <div class="footer-inner">
      <div>© 2025 <?php echo $name; ?></div>
      <div>Help • Returns • Seller Center • Careers</div>
    </div>
  </footer>

</body>
</html>
<script>
$(document).ready(function(){

  $(".cat").click(function(){

    let category = $(this).data("category");

    // active highlight
    $(".cat").removeClass("active-cat");
    $(this).addClass("active-cat");

    $.ajax({
      url: "fetch-products.php",
      type: "POST",
      data: { category: category },
      success: function(data){
        $("#productGrid").html(data);
      }
    });

  });

});
</script>