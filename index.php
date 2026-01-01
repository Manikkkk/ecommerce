<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>ModernShop | Buy Laptops, Desktop PCs & Tablets Online</title>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- SEO Meta Tags -->
  <meta name="description" content="ModernShop is a trusted online shopping platform to buy laptops, desktop PCs, tablets, and gaming products at best prices with secure payment.">
  <meta name="keywords" content="online shopping, laptops, desktop pc, tablets, electronics store">
  <meta name="robots" content="index, follow">
  <meta name="author" content="ElectronicShop">

  <!-- Open Graph -->
  <meta property="og:title" content="ModernShop – Online Electronics Store">
  <meta property="og:description" content="Shop latest laptops, PCs and tablets with secure payment and fast delivery.">
  <meta property="og:type" content="website">
</head>

<body>

<?php include 'includes/modern_navbar.php'; ?>

<main>

  <!-- HERO SECTION -->
  <section style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 4rem 0;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 text-white">
          <h1>Buy Laptops, Desktop PCs & Tablets Online</h1><
          <p style="font-size:1.2rem;">Shop the latest tech products with secure payment and fast delivery</p>
          <a href="#products" class="btn btn-light mt-3">Shop Now</a>
        </div>

        <div class="col-md-6">
          <img 
            src="images/dell-xps-15-9560.jpg"
            alt="Dell XPS 15 High Performance Laptop"
            class="img-fluid rounded"
            loading="lazy"
          >
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURES -->
  <section style="padding:3rem 0;">
    <div class="container">
      <div class="row text-center">

        <div class="col-md-4">
          <h2>Free Shipping</h2>
          <p>On orders over Rs500000</p>
        </div>

        <div class="col-md-4">
          <h2>Secure Payment</h2>
          <p>100% secure transactions</p>
        </div>

        <div class="col-md-4">
          <h2>24/7 Support</h2>
          <p>Dedicated customer service</p>
        </div>

      </div>
    </div>
  </section>

  <!-- CATEGORIES -->
  <section id="categories" style="background:#f8fafc; padding:3rem 0;">
    <div class="container">
      <h2 class="text-center mb-4">Shop by Category</h2>
      <div class="row">

        <?php
        $conn = $pdo->open();
        try{
          $stmt = $conn->prepare("
            SELECT c.*, COUNT(p.id) as product_count,
            (SELECT photo FROM products WHERE category_id = c.id LIMIT 1) as cat_image
            FROM category c
            LEFT JOIN products p ON c.id = p.category_id
            GROUP BY c.id
          ");
          $stmt->execute();

          foreach($stmt as $row){
            // Set custom category images
            if($row['name'] == 'Laptops'){
              $image = 'images/dell-xps-15-9560.jpg';
            } elseif($row['name'] == 'Desktop PC'){
              $image = 'images/hp-pavilion-power-580-015na-gaming-pc.jpg';
            } elseif($row['name'] == 'Tablets'){
              $image = 'images/apple-10-5-ipad-pro-64-gb-space-grey-2017.jpg';
            } elseif($row['name'] == 'Smart Phones'){
              $image = 'images/samsung-note-8.jpg';
            } else {
              $image = (!empty($row['cat_image'])) ? 'images/'.$row['cat_image'] : 'images/noimage.jpg';
            }
            echo "
              <div class='col-md-3 col-sm-6 mb-4'>
                <a href='category.php?category=".$row['cat_slug']."' class='text-decoration-none'>
                  <div class='card h-100'>
                    <img src='".$image."' alt='".$row['name']." products' class='card-img-top' style='height: 200px; object-fit: cover;' loading='lazy'>
                    <div class='card-body text-center'>
                      <h3>".$row['name']."</h3>
                      <p>".$row['product_count']." Products</p>
                    </div>
                  </div>
                </a>
              </div>
            ";
          }
        } catch(PDOException $e){
          echo $e->getMessage();
        }
        ?>

      </div>
    </div>
  </section>

  <!-- PRODUCTS -->
  <section id="products" style="padding:3rem 0;">
    <div class="container">
      <h2 class="text-center mb-3">Top Selling Products</h2>
      <p class="text-center mb-4">Our most popular items this month</p>

      <div class="row">

        <?php
        try{
          $stmt = $conn->prepare("
            SELECT p.*, c.name AS catname
            FROM products p
            LEFT JOIN category c ON p.category_id = c.id
            ORDER BY p.counter DESC
            LIMIT 5
          ");
          $stmt->execute();

          foreach($stmt as $row){
            $image = (!empty($row['photo'])) ? 'images/'.$row['photo'] : 'images/noimage.jpg';
            echo "
              <div class='col-md-4 mb-4'>
                <div class='card h-100'>
                  <img src='".$image."' alt='".$row['name']." - Buy Online' class='card-img-top' loading='lazy'>
                  <div class='card-body'>
                    <span>".$row['catname']."</span>
                    <h3>".$row['name']."</h3>
                    <p>Rs. ".number_format($row['price'],2)."</p>
                    <a href='product.php?product=".$row['slug']."' class='btn btn-outline-primary'>View Product</a>
                  </div>
                </div>
              </div>
            ";
          }
        } catch(PDOException $e){
          echo $e->getMessage();
        }
        $pdo->close();
        ?>

      </div>
    </div>
  </section>

</main>

<!-- FOOTER -->
<footer style="background:#111827; color:white; padding:3rem 0;">
  <div class="container text-center">
    <h3>ElectronicShop</h3>
    <p>Your trusted online electronics shopping platform</p>
    <p>&copy; 2024 ElectronicShop. All rights reserved.</p>
  </div>
</footer>

<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
  $('.cart_add').click(function(e){
    e.preventDefault();
    let id = $(this).data('id');
    $.post('cart_add.php',{id:id,quantity:1});
  });
});
</script>

</body>
</html>
