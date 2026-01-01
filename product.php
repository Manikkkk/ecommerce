<?php include 'includes/session.php'; ?>
<?php
	$conn = $pdo->open();

	$slug = $_GET['product'];

	try{
		 		
	    $stmt = $conn->prepare("SELECT *, products.name AS prodname, category.name AS catname, products.id AS prodid FROM products LEFT JOIN category ON category.id=products.category_id WHERE slug = :slug");
	    $stmt->execute(['slug' => $slug]);
	    $product = $stmt->fetch();
		
	}
	catch(PDOException $e){
		echo "There is some problem in connection: " . $e->getMessage();
	}

	//page view
	$now = date('Y-m-d');
	if($product['date_view'] == $now){
		$stmt = $conn->prepare("UPDATE products SET counter=counter+1 WHERE id=:id");
		$stmt->execute(['id'=>$product['prodid']]);
	}
	else{
		$stmt = $conn->prepare("UPDATE products SET counter=1, date_view=:now WHERE id=:id");
		$stmt->execute(['id'=>$product['prodid'], 'now'=>$now]);
	}

?>
<?php include 'includes/header.php'; ?>
<body>

<?php include 'includes/modern_navbar.php'; ?>

<main class="container" style="padding: 2rem 0;">
  <div class="row">
    <div class="col-md-6">
      <div style="background: white; border-radius: 1rem; padding: 2rem; box-shadow: var(--shadow);">
        <?php
          $image = (!empty($product['photo'])) ? 'images/'.$product['photo'] : 'images/noimage.jpg';
        ?>
        <img src="<?php echo $image; ?>" class="product-image" style="width: 100%; height: 400px; object-fit: cover; border-radius: 0.5rem;">
      </div>
    </div>
    
    <div class="col-md-6">
      <div style="background: white; border-radius: 1rem; padding: 2rem; box-shadow: var(--shadow);">
        <div class="callout" id="callout" style="display:none; margin-bottom: 1rem; padding: 1rem; border-radius: 0.5rem; position: relative;">
          <button type="button" class="close" style="position: absolute; right: 1rem; top: 0.5rem; background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
          <span class="message"></span>
        </div>
        
        <h1 style="font-size: 2rem; font-weight: 700; color: var(--text); margin-bottom: 1rem;">
          <?php echo $product['prodname']; ?>
        </h1>
        
        <div style="color: var(--text-light); margin-bottom: 1rem;">
          Category: <a href="category.php?category=<?php echo $product['cat_slug']; ?>" style="color: var(--primary); text-decoration: none;"><?php echo $product['catname']; ?></a>
          <span style="margin-left: 1rem;"><i class="fas fa-eye"></i> <?php echo $product['counter']; ?> views</span>
        </div>
        
        <div style="font-size: 2rem; font-weight: 700; color: var(--primary); margin-bottom: 2rem;">
          Rs. <?php echo number_format($product['price'], 2); ?>
        </div>
        
        <div style="margin-bottom: 2rem;">
          <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 1rem;">Description</h3>
          <div style="color: var(--text-light); line-height: 1.6;">
            <?php echo $product['description']; ?>
          </div>
        </div>
        
        <form id="productForm" style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
          <div style="display: flex; align-items: center; gap: 0.5rem;">
            <button type="button" id="minus" class="btn btn-outline" style="padding: 0.5rem 0.75rem;">
              <i class="fas fa-minus"></i>
            </button>
            <input type="number" name="quantity" id="quantity" value="1" min="1" max="5" style="width: 80px; padding: 0.5rem; border: 1px solid var(--border); border-radius: 0.5rem; text-align: center;">
            <button type="button" id="add" class="btn btn-outline" style="padding: 0.5rem 0.75rem;">
              <i class="fas fa-plus"></i>
            </button>
            <input type="hidden" value="<?php echo $product['prodid']; ?>" name="id">
          </div>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-cart-plus"></i> Add to Cart
          </button>
        </form>
      </div>
    </div>
  </div>
  
  <!-- Reviews Section -->
  <div class="row" style="margin-top: 3rem;">
    <div class="col-12">
      <div style="background: white; border-radius: 1rem; padding: 2rem; box-shadow: var(--shadow);">
        <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 2rem;">Customer Reviews</h2>
        
        <!-- Review Form -->
        <div style="background: var(--secondary); padding: 1.5rem; border-radius: 0.5rem; margin-bottom: 2rem;">
          <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 1rem;">Write Your Name</h3>
          <form id="reviewForm">
            <input type="hidden" name="product_id" value="<?php echo $product['prodid']; ?>">
            <?php if(!isset($_SESSION['user'])): ?>
            <div style="margin-bottom: 1rem;">
              <input type="text" name="name" placeholder="Your Name" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>
            <?php endif; ?>
            <div style="margin-bottom: 1rem;">
              <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Rating:</label>
              <select name="rating" required style="padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                <option value="5">5 Stars - Excellent</option>
                <option value="4">4 Stars - Good</option>
                <option value="3">3 Stars - Average</option>
                <option value="2">2 Stars - Poor</option>
                <option value="1">1 Star - Terrible</option>
              </select>
            </div>
            <div style="margin-bottom: 1rem;">
              <textarea name="comment" placeholder="Write your review..." required rows="4" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Review</button>
          </form>
        </div>
        
        <!-- Reviews List -->
        <div id="reviewsList">
          <?php
            $stmt = $conn->prepare("SELECT * FROM reviews WHERE product_id = :product_id ORDER BY created_at DESC");
            $stmt->execute(['product_id' => $product['prodid']]);
            $reviews = $stmt->fetchAll();
            
            if(count($reviews) > 0){
              foreach($reviews as $review){
                $stars = str_repeat('<i class="fas fa-star" style="color: #fbbf24;"></i>', $review['rating']);
                $stars .= str_repeat('<i class="far fa-star" style="color: #d1d5db;"></i>', 5 - $review['rating']);
                echo '
                  <div style="border-bottom: 1px solid var(--border); padding: 1.5rem 0;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                      <div>
                        <strong style="font-size: 1.1rem;">'.$review['name'].'</strong>
                        <div style="margin-top: 0.25rem;">'.$stars.'</div>
                      </div>
                      <span style="color: var(--text-light); font-size: 0.9rem;">'.date('M d, Y', strtotime($review['created_at'])).'</span>
                    </div>
                    <p style="color: var(--text-light); margin: 0;">'.$review['comment'].'</p>
                  </div>
                ';
              }
            } else {
              echo '<p style="color: var(--text-light); text-align: center;">No reviews yet. Be the first to review this product!</p>';
            }
          ?>
        </div>
      </div>
    </div>
  </div>
</main>

<?php $pdo->close(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
	$('#add').click(function(e){
		e.preventDefault();
		var quantity = $('#quantity').val();
		if(quantity < 5){
			quantity++;
		}
		$('#quantity').val(quantity);
	});
	$('#minus').click(function(e){
		e.preventDefault();
		var quantity = $('#quantity').val();
		if(quantity > 1){
			quantity--;
		}
		$('#quantity').val(quantity);
	});
	
	$('#productForm').submit(function(e){
		e.preventDefault();
		var id = $('input[name="id"]').val();
		var quantity = $('#quantity').val();
		if(confirm('Add this product to cart?')){
			$.ajax({
				type: 'POST',
				url: 'cart_add.php',
				data: {id:id, quantity:quantity},
				dataType: 'json',
				success: function(response){
					if(!response.error){
						getCart();
						$('#callout').removeClass('callout-danger').addClass('callout-success').show();
						$('.message').text('Product added to cart!');
					} else {
						$('#callout').removeClass('callout-success').addClass('callout-danger').show();
						$('.message').text(response.message);
					}
				}
			});
		}
	});
	
	$('.close').click(function(){
		$('#callout').hide();
	});
	
	$('#reviewForm').submit(function(e){
		e.preventDefault();
		var formData = $(this).serialize();
		$.ajax({
			type: 'POST',
			url: 'review_add.php',
			data: formData,
			dataType: 'json',
			success: function(response){
				if(response.success){
					alert('Review submitted successfully!');
					location.reload();
				} else {
					alert('Error submitting review');
				}
			}
		});
	});
	
	getCart();
});

function getCart(){
	$.ajax({
		type: 'POST',
		url: 'cart_fetch.php',
		dataType: 'json',
		success: function(response){
			$('#cart_menu').text(response.count);
		}
	});
}
</script>
</body>
</html>