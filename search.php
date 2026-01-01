<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body>

	<?php include 'includes/modern_navbar.php'; ?>
	
	<main class="container" style="padding: 2rem 0;">
		<div class="row">
			<div class="col-md-12">
				<form method="POST" action="search.php" style="margin-bottom: 2rem;">
					<div style="display: flex; gap: 0.5rem;">
						<input type="text" name="keyword" class="form-control" placeholder="Search products..." value="<?php echo isset($_POST['keyword']) ? $_POST['keyword'] : ''; ?>" required style="flex: 1; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
						<button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">
							<i class="fas fa-search"></i> Search
						</button>
					</div>
				</form>
			<?php
			$conn = $pdo->open();
			$keyword = isset($_POST['keyword']) ? $_POST['keyword'] : '';
			
			$stmt = $conn->prepare("SELECT COUNT(*) AS numrows FROM products WHERE name LIKE :keyword");
			$stmt->execute(['keyword' => '%'.$keyword.'%']);
			$row = $stmt->fetch();
			
			if($row['numrows'] < 1){
				echo '<h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 2rem;">No results found for <i>'.$keyword.'</i></h1>';
			}
			else{
				echo '<h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 2rem;">Search results for <i>'.$keyword.'</i></h1>';
				echo '<div class="product-grid">';
				try{
					$stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE :keyword");
					$stmt->execute(['keyword' => '%'.$keyword.'%']);
					
					foreach ($stmt as $row) {
						$highlighted = preg_filter('/' . preg_quote($keyword, '/') . '/i', '<b>$0</b>', $row['name']);
						$image = (!empty($row['photo'])) ? 'images/'.$row['photo'] : 'images/noimage.jpg';
						echo "
							<div class='product-card'>
								<img src='".$image."' alt='".$row['name']."' class='product-image'>
								<div class='product-info'>
									<h3 class='product-title'>".$highlighted."</h3>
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
					echo '</div>';
				}
				catch(PDOException $e){
					echo "Error: " . $e->getMessage();
				}
			}
			$pdo->close();
			?>
			</div>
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
