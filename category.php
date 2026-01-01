<?php include 'includes/session.php'; ?>
<?php
	$slug = isset($_GET['category']) ? $_GET['category'] : '';
	
	if(empty($slug)) {
		header('location: index.php');
		exit();
	}

	$conn = $pdo->open();
	$catid = 0;
	$catname = '';

	try{
		$stmt = $conn->prepare("SELECT * FROM category WHERE cat_slug = :slug");
		$stmt->execute(['slug' => $slug]);
		$cat = $stmt->fetch();
		if($cat) {
			$catid = $cat['id'];
			$catname = $cat['name'];
		} else {
			$pdo->close();
			header('location: index.php');
			exit();
		}
	}
	catch(PDOException $e){
		echo "Error: " . $e->getMessage();
	}

	$pdo->close();

?>
<?php include 'includes/header.php'; ?>
<body>

	<?php include 'includes/modern_navbar.php'; ?>
	 
	<main class="container" style="padding: 2rem 0;">
		<h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 2rem; color: var(--text);"><?php echo $catname; ?></h1>
		<div class="product-grid">
			<?php
				$conn = $pdo->open();
				try{
					$stmt = $conn->prepare("SELECT * FROM products WHERE category_id = :catid");
					$stmt->execute(['catid' => $catid]);
					foreach ($stmt as $row) {
						$image = (!empty($row['photo'])) ? 'images/'.$row['photo'] : 'images/noimage.jpg';
						echo "
							<div class='product-card'>
								<img src='".$image."' alt='".$row['name']."' class='product-image'>
								<div class='product-info'>
									<h3 class='product-title'>".$row['name']."</h3>
									<div class='product-price'>Rs. ".number_format($row['price'], 2)."</div>
									<div class='product-actions'>
										<a href='product.php?product=".$row['slug']."' class='btn btn-outline'>View</a>
										<button class='btn btn-primary cart_add' data-id='".$row['id']."'>
											<i class='fas fa-cart-plus'></i> Add
										</button>
									</div>
								</div>
							</div>
						";
					}
				}
				catch(PDOException $e){
					echo "Error: " . $e->getMessage();
				}
				$pdo->close();
			?>
		</div>
	</main>
	
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script>
	$(function(){
		$('.cart_add').click(function(e){
			e.preventDefault();
			var id = $(this).data('id');
			if(confirm('Add this product to cart?')){
				$.ajax({
					type: 'POST',
					url: 'cart_add.php',
					data: {id:id, quantity:1},
					dataType: 'json',
					success: function(response){
						if(!response.error){
							getCart();
						}
					}
				});
			}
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