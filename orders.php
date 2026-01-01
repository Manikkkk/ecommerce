<?php include 'includes/session.php'; ?>
<?php
	if(!isset($_SESSION['user'])){
		header('location: index.php');
	}
?>
<?php include 'includes/header.php'; ?>
<body>

<?php include 'includes/modern_navbar.php'; ?>

<main class="container" style="padding: 2rem 0;">
	<h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 2rem;">My Orders</h1>
	
	<?php
		if(isset($_SESSION['error'])){
			echo "<div class='alert alert-danger'>".$_SESSION['error']."</div>";
			unset($_SESSION['error']);
		}
		if(isset($_SESSION['success'])){
			echo "<div class='alert alert-success'>".$_SESSION['success']."</div>";
			unset($_SESSION['success']);
		}
	?>
	
	<div class="card">
		<div class="card-body">
			<table class="table table-striped" id="ordersTable">
				<thead>
					<tr>
						<th>Order Date</th>
						<th>Transaction ID</th>
						<th>Items</th>
						<th>Total Amount</th>
						<th>Payment Method</th>
						<th>Delivery Date</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$conn = $pdo->open();
						try{
							$stmt = $conn->prepare("SELECT * FROM sales WHERE user_id=:user_id ORDER BY sales_date DESC");
							$stmt->execute(['user_id'=>$user['id']]);
							foreach($stmt as $row){
								$stmt2 = $conn->prepare("SELECT * FROM details LEFT JOIN products ON products.id=details.product_id WHERE sales_id=:id");
								$stmt2->execute(['id'=>$row['id']]);
								$total = 0;
								$items = 0;
								foreach($stmt2 as $row2){
									$subtotal = $row2['price']*$row2['quantity'];
									$total += $subtotal;
									$items += $row2['quantity'];
								}
								$delivery_date = date('M d, Y', strtotime($row['sales_date'].' +3 days'));
								$days_left = ceil((strtotime($row['sales_date'].' +3 days') - time()) / 86400);
								$delivery_text = $days_left > 0 ? $days_left.' days left' : 'Delivered';
								$order_status = isset($row['status']) ? $row['status'] : 'pending';
								if($order_status == 'delivered') {
									$status = '<span class="badge bg-success">Delivered</span>';
								} elseif($order_status == 'in_process') {
									$status = '<span class="badge bg-warning">In Process</span>';
								} elseif($order_status == 'cancelled') {
									$status = '<span class="badge bg-danger">Cancelled</span>';
								} else {
									$status = '<span class="badge bg-secondary">Pending</span>';
								}
								$payment_method = isset($row['payment_method']) ? ucfirst($row['payment_method']) : 'N/A';
								echo "
									<tr>
										<td>".date('M d, Y', strtotime($row['sales_date']))."</td>
										<td>".$row['pay_id']."</td>
										<td>".$items." item(s)</td>
										<td>Rs. ".number_format($total, 2)."</td>
										<td>".$payment_method."</td>
										<td>".$delivery_date."<br><small class='text-muted'>".$delivery_text."</small></td>
										<td>".$status."</td>
										<td><button class='btn btn-primary btn-sm view-order' data-id='".$row['id']."'><i class='fas fa-eye'></i> View Details</button></td>
									</tr>
								";
							}
						}
						catch(PDOException $e){
							echo $e->getMessage();
						}
						$pdo->close();
					?>
				</tbody>
			</table>
		</div>
	</div>
</main>

<!-- Order Details Modal -->
<div class="modal fade" id="orderModal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Order Details</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<div class="row mb-3">
					<div class="col-md-6">
						<h6>Customer Information</h6>
						<p><strong>Name:</strong> <span id="customer_name"></span></p>
						<p><strong>Email:</strong> <span id="customer_email"></span></p>
						<p><strong>Phone:</strong> <span id="customer_phone"></span></p>
						<p><strong>Location:</strong> <span id="customer_address"></span></p>
					</div>
					<div class="col-md-6">
						<h6>Order Information</h6>
						<p><strong>Order Date:</strong> <span id="order_date"></span></p>
						<p><strong>Transaction ID:</strong> <span id="transaction_id"></span></p>
						<p><strong>Payment Method:</strong> <span id="payment_method"></span></p>
						<p><strong>Estimated Delivery:</strong> <span id="delivery_date"></span></p>
					</div>
				</div>
				<div class="alert alert-info" style="margin-bottom: 1rem;">
					<i class="fas fa-info-circle"></i> <strong>Important:</strong> Please pick up the phone when the delivery person calls you. Keep your phone accessible during delivery hours.
				</div>
				<h6>Order Items</h6>
				<table class="table table-bordered">
					<thead>
						<tr>
							<th>Product</th>
							<th>Price</th>
							<th>Quantity</th>
							<th>Subtotal</th>
						</tr>
					</thead>
					<tbody id="order_items"></tbody>
					<tfoot>
						<tr>
							<td colspan="3" class="text-end"><strong>Total:</strong></td>
							<td><strong id="order_total"></strong></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.0/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.0/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
	$('#ordersTable').DataTable();
	
	$('.view-order').click(function(){
		var id = $(this).data('id');
		$.ajax({
			type: 'POST',
			url: 'order_details.php',
			data: {id:id},
			dataType: 'json',
			success: function(response){
				$('#customer_name').text(response.name);
				$('#customer_email').text(response.email);
				$('#customer_phone').text(response.phone);
				$('#customer_address').text(response.address);
				$('#order_date').text(response.date);
				$('#transaction_id').text(response.transaction);
				$('#payment_method').text(response.payment_method);
				$('#delivery_date').text(response.delivery_date);
				$('#order_items').html(response.items);
				$('#order_total').text(response.total);
				
				var modal = new bootstrap.Modal(document.getElementById('orderModal'));
				modal.show();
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
