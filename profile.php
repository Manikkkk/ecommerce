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
	<h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 2rem;">My Profile</h1>
	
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
	
	<div class="card" style="margin-bottom: 2rem;">
		<div class="card-body" style="padding: 2rem;">
			<div class="row">
				<div class="col-md-3 text-center">
					<img src="<?php echo (!empty($user['photo'])) ? 'images/'.$user['photo'] : 'images/profile.jpg'; ?>" style="width: 100%; max-width: 200px; border-radius: 50%; border: 4px solid var(--primary); margin-bottom: 1rem;">
					<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal">
						<i class="fas fa-edit"></i> Edit Profile
					</button>
				</div>
				<div class="col-md-9">
					<h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 1.5rem; color: var(--text);"><?php echo $user['firstname'].' '.$user['lastname']; ?></h2>
					<div style="display: grid; gap: 1rem;">
						<div style="display: flex; align-items: center; gap: 1rem;">
							<i class="fas fa-envelope" style="color: var(--primary); width: 24px;"></i>
							<div>
								<strong>Email:</strong> <?php echo $user['email']; ?>
							</div>
						</div>
						<div style="display: flex; align-items: center; gap: 1rem;">
							<i class="fas fa-phone" style="color: var(--primary); width: 24px;"></i>
							<div>
								<strong>Contact:</strong> <?php echo (!empty($user['contact_info'])) ? $user['contact_info'] : 'N/A'; ?>
							</div>
						</div>
						<div style="display: flex; align-items: center; gap: 1rem;">
							<i class="fas fa-map-marker-alt" style="color: var(--primary); width: 24px;"></i>
							<div>
								<strong>Address:</strong> <?php echo (!empty($user['address'])) ? $user['address'] : 'N/A'; ?>
							</div>
						</div>
						<div style="display: flex; align-items: center; gap: 1rem;">
							<i class="fas fa-calendar" style="color: var(--primary); width: 24px;"></i>
							<div>
								<strong>Member Since:</strong> <?php echo date('M d, Y', strtotime($user['created_on'])); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div class="card">
		<div class="card-header" style="background: var(--secondary); padding: 1.5rem;">
			<h3 style="font-size: 1.5rem; font-weight: 600; margin: 0;">
				<i class="fas fa-history"></i> Transaction History
			</h3>
		</div>
		<div class="card-body">
			<table class="table table-striped" id="example1">
				<thead>
					<tr>
						<th>Date</th>
						<th>Transaction#</th>
						<th>Amount</th>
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
							foreach($stmt2 as $row2){
								$subtotal = $row2['price']*$row2['quantity'];
								$total += $subtotal;
							}
							echo "
								<tr>
									<td>".date('M d, Y', strtotime($row['sales_date']))."</td>
									<td>".$row['pay_id']."</td>
									<td>Rs. ".number_format($total, 2)."</td>
									<td><button class='btn btn-primary btn-sm transact' data-id='".$row['id']."' data-bs-toggle='modal' data-bs-target='#transactionModal'><i class='fas fa-eye'></i> View</button></td>
								</tr>
							";
						}
					}
					catch(PDOException $e){
						echo "Error: " . $e->getMessage();
					}
					$pdo->close();
				?>
				</tbody>
			</table>
		</div>
	</div>
</main>

<!-- Transaction Modal -->
<div class="modal fade" id="transactionModal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Transaction Details</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<p><strong>Date:</strong> <span id="date"></span></p>
				<p><strong>Transaction ID:</strong> <span id="transid"></span></p>
				<table class="table table-bordered">
					<thead>
						<tr>
							<th>Product</th>
							<th>Price</th>
							<th>Quantity</th>
							<th>Subtotal</th>
						</tr>
					</thead>
					<tbody id="detail"></tbody>
					<tfoot>
						<tr>
							<td colspan="3" class="text-end"><strong>Total:</strong></td>
							<td><strong id="total"></strong></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Edit Profile</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<form method="POST" action="profile_edit.php" enctype="multipart/form-data">
				<div class="modal-body">
					<div class="form-group" style="margin-bottom: 1rem;">
						<label class="form-label">Profile Photo</label>
						<label for="photoUpload" class="btn btn-outline" style="cursor: pointer; display: inline-block;">
							<i class="fas fa-upload"></i> Choose File
						</label>
						<input type="file" id="photoUpload" class="form-input" name="photo" accept="image/*" style="display: none;">
						<span id="fileName" style="margin-left: 0.5rem; color: var(--text-light);"></span>
					</div>
					<div class="form-group" style="margin-bottom: 1rem;">
						<label class="form-label">Email</label>
						<input type="email" class="form-input" name="email" value="<?php echo $user['email']; ?>" required>
					</div>
					<div class="form-group" style="margin-bottom: 1rem;">
						<label class="form-label">First Name</label>
						<input type="text" class="form-input" name="firstname" value="<?php echo $user['firstname']; ?>" required>
					</div>
					<div class="form-group" style="margin-bottom: 1rem;">
						<label class="form-label">Last Name</label>
						<input type="text" class="form-input" name="lastname" value="<?php echo $user['lastname']; ?>" required>
					</div>
					<div class="form-group" style="margin-bottom: 1rem;">
						<label class="form-label">Contact Info</label>
						<input type="text" class="form-input" name="contact" pattern="[0-9]{10}" title="Please enter 10 digit phone number" value="<?php echo $user['contact_info']; ?>">
						<small style="color: var(--text-light);">10 digits only</small>
					</div>
					<div class="form-group" style="margin-bottom: 1rem;">
						<label class="form-label">Address</label>
						<textarea class="form-input" name="address" rows="3"><?php echo $user['address']; ?></textarea>
					</div>
					<input type="hidden" name="curr_password" value="dummy">
					<input type="hidden" name="password" value="<?php echo $user['password']; ?>">
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" name="edit" class="btn btn-primary">Save Changes</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.0/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.0/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
	$('#example1').DataTable();
	
	$(document).on('click', '.transact', function(e){
		e.preventDefault();
		var id = $(this).data('id');
		$.ajax({
			type: 'POST',
			url: 'transaction.php',
			data: {id:id},
			dataType: 'json',
			success:function(response){
				$('#date').html(response.date);
				$('#transid').html(response.transaction);
				$('#detail').html(response.list);
				$('#total').html(response.total);
			}
		});
	});

	$("#transactionModal").on("hidden.bs.modal", function () {
	    $('#detail').html('');
	});
	
	$('#photoUpload').change(function(){
		var fileName = $(this).val().split('\\').pop();
		$('#fileName').text(fileName ? fileName : '');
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
