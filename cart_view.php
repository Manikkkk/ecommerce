<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body>

	<?php include 'includes/modern_navbar.php'; ?>
	 
	<main class="container" style="padding: 2rem 0;">
		<h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 2rem; color: var(--text);">Shopping Cart</h1>
		
		<div style="background: white; border-radius: 1rem; box-shadow: var(--shadow); overflow: hidden;">
			<div style="overflow-x: auto;">
				<table class="table" style="margin: 0;">
					<thead style="background: var(--secondary);">
						<tr>
							<th style="padding: 1rem; border: none;">Action</th>
							<th style="padding: 1rem; border: none;">Product</th>
							<th style="padding: 1rem; border: none;">Price</th>
							<th style="padding: 1rem; border: none;">Quantity</th>
							<th style="padding: 1rem; border: none;">Subtotal</th>
						</tr>
					</thead>
					<tbody id="tbody">
					</tbody>
				</table>
			</div>
		</div>
		
		<div style="margin-top: 2rem; padding: 2rem; background: white; border-radius: 1rem; box-shadow: var(--shadow);">
			<?php
				if(isset($_SESSION['user'])){
					echo "
						<div style='text-align: right;'>
							<h3 style='margin-bottom: 1rem;'>Total: <span id='total_amount' style='color: var(--primary);'>Rs. 0.00</span></h3>
							<button class='btn btn-primary' data-bs-toggle='modal' data-bs-target='#checkoutModal' style='padding: 1rem 2rem; font-size: 1.1rem;'>
								<i class='fas fa-shopping-bag'></i> Proceed to Checkout
							</button>
						</div>
					";
				}
				else{
					echo "
						<div style='text-align: center; padding: 2rem;'>
							<h4 style='color: var(--text); margin-bottom: 1rem;'>Ready to checkout?</h4>
							<p style='color: var(--text-light); margin-bottom: 2rem;'>Please login to complete your purchase</p>
							<a href='login.php' class='btn btn-primary'>Login to Checkout</a>
						</div>
					";
				}
			?>
		</div>
	</main>
	
	<!-- Checkout Modal -->
	<div class="modal fade" id="checkoutModal" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Checkout Information</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>
				<form id="checkoutForm" method="POST" action="checkout_process.php">
					<div class="modal-body">
						<div class="form-group" style="margin-bottom: 1rem;">
							<label class="form-label">Full Name</label>
							<input type="text" class="form-input" name="fullname" value="<?php echo isset($user) ? $user['firstname'].' '.$user['lastname'] : ''; ?>" readonly style="background: #f1f5f9;">
						</div>
						<div class="form-group" style="margin-bottom: 1rem;">
							<label class="form-label">Email</label>
							<input type="email" class="form-input" name="email" value="<?php echo isset($user) ? $user['email'] : ''; ?>" readonly style="background: #f1f5f9;">
						</div>
						<div class="form-group" style="margin-bottom: 1rem;">
							<label class="form-label">Phone Number</label>
							<input type="tel" class="form-input" id="checkout_phone" name="phone" pattern="[0-9]{10}" title="Please enter 10 digit phone number" value="<?php echo isset($user) ? $user['contact_info'] : ''; ?>" required placeholder="Enter 10 digit phone number">
							<small style="color: var(--text-light);">10 digits only</small>
						</div>
						<div class="form-group" style="margin-bottom: 1rem;">
							<label class="form-label">Delivery Address</label>
							<textarea class="form-input" id="checkout_address" name="address" rows="3" required placeholder="Enter delivery address"><?php echo isset($user) ? $user['address'] : ''; ?></textarea>
						</div>
						<div class="form-group">
							<label class="form-label">Payment Method</label>
							<select class="form-input" id="payment_method" name="payment_method" required>
								<option value="">Select Payment Method</option>
								<option value="cod">Cash on Delivery</option>
								<option value="online">Online Payment</option>
							</select>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
						<button type="submit" class="btn btn-primary">Place Order</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Payment Gateway Modal -->
	<div class="modal fade" id="paymentGatewayModal" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Select Payment Gateway</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>
				<div class="modal-body">
					<p style="margin-bottom: 1.5rem; color: var(--text-light);">Choose your preferred payment method:</p>
					<div style="display: grid; gap: 1rem;">
						<div class="payment-option" data-gateway="esewa" style="border: 2px solid var(--border); border-radius: 0.5rem; padding: 1.5rem; cursor: pointer; text-align: center; transition: all 0.3s;">
							<img src="https://esewa.com.np/common/images/esewa_logo.png" alt="eSewa" style="height: 60px; margin-bottom: 0.5rem;">
							<h6 style="margin: 0;">Pay with eSewa</h6>
						</div>
						<div class="payment-option" data-gateway="khalti" style="border: 2px solid var(--border); border-radius: 0.5rem; padding: 1.5rem; cursor: pointer; text-align: center; transition: all 0.3s;">
							<img src="https://web.khalti.com/static/img/logo1.png" alt="Khalti" style="height: 60px; margin-bottom: 0.5rem;">
							<h6 style="margin: 0;">Pay with Khalti</h6>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- eSewa Payment Modal -->
	<div class="modal fade" id="esewaModal" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header" style="background: #60bb46; color: white;">
					<h5 class="modal-title"><img src="https://esewa.com.np/common/images/esewa_logo.png" alt="eSewa" style="height: 30px;"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
				</div>
				<div class="modal-body">
					<div style="text-align: center; margin-bottom: 1.5rem;">
						<h4>Payment Amount</h4>
						<h2 style="color: #60bb46;" id="esewa_amount">Rs. 0.00</h2>
					</div>
					<div class="form-group" style="margin-bottom: 1rem;">
						<label class="form-label">eSewa ID / Mobile Number</label>
						<input type="text" class="form-input" id="esewa_id" placeholder="Enter your eSewa ID" required>
					</div>
					<div class="form-group" style="margin-bottom: 1rem;">
						<label class="form-label">Password</label>
						<input type="password" class="form-input" id="esewa_password" placeholder="Enter password" required>
					</div>
					<button type="button" class="btn btn-primary" id="esewa_submit" style="width: 100%; background: #60bb46; border: none;">Continue</button>
				</div>
			</div>
		</div>
	</div>

	<!-- eSewa OTP Modal -->
	<div class="modal fade" id="esewaOtpModal" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header" style="background: #60bb46; color: white;">
					<h5 class="modal-title">Verify OTP</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
				</div>
				<div class="modal-body">
					<div class="alert alert-info">
						<i class="fas fa-info-circle"></i> OTP has been sent to your mobile number
					</div>
					<div class="form-group" style="margin-bottom: 1rem;">
						<label class="form-label">Enter OTP</label>
						<input type="text" class="form-input" id="esewa_otp" placeholder="Enter 6-digit OTP" maxlength="6" required>
						<small class="text-muted">Demo OTP: 123456</small>
					</div>
					<button type="button" class="btn btn-primary" id="esewa_verify" style="width: 100%; background: #60bb46; border: none;">Verify & Pay</button>
				</div>
			</div>
		</div>
	</div>

	<?php $pdo->close(); ?>
	
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
var total = 0;
$(function(){
	$(document).on('click', '.cart_delete', function(e){
		e.preventDefault();
		var id = $(this).data('id');
		$.ajax({
			type: 'POST',
			url: 'cart_delete.php',
			data: {id:id},
			dataType: 'json',
			success: function(response){
				if(!response.error){
					getDetails();
					getCart();
					getTotal();
				}
			}
		});
	});

	$(document).on('click', '.minus', function(e){
		e.preventDefault();
		var id = $(this).data('id');
		var qty = $('#qty_'+id).val();
		if(qty>1){
			qty--;
		}
		$('#qty_'+id).val(qty);
		$.ajax({
			type: 'POST',
			url: 'cart_update.php',
			data: {
				id: id,
				qty: qty,
			},
			dataType: 'json',
			success: function(response){
				if(!response.error){
					getDetails();
					getCart();
					getTotal();
				}
			}
		});
	});

	$(document).on('click', '.add', function(e){
		e.preventDefault();
		var id = $(this).data('id');
		var qty = $('#qty_'+id).val();
		if(qty < 5){
			qty++;
		}
		$('#qty_'+id).val(qty);
		$.ajax({
			type: 'POST',
			url: 'cart_update.php',
			data: {
				id: id,
				qty: qty,
			},
			dataType: 'json',
			success: function(response){
				if(!response.error){
					getDetails();
					getCart();
					getTotal();
				}
			}
		});
	});

	getDetails();
	getTotal();
	getCart();

	$('#checkoutForm').submit(function(e){
		e.preventDefault();
		var paymentMethod = $('#payment_method').val();
		
		if(paymentMethod === 'online'){
			$('#checkoutModal').modal('hide');
			$('#paymentGatewayModal').modal('show');
		} else if(paymentMethod === 'cod'){
			this.submit();
		}
	});

	$('.payment-option').click(function(){
		var gateway = $(this).data('gateway');
		
		if(gateway === 'esewa'){
			$('#paymentGatewayModal').modal('hide');
			$('#esewa_amount').text('Rs. ' + parseFloat(total).toFixed(2));
			$('#esewaModal').modal('show');
		} else if(gateway === 'khalti'){
			var phone = $('#checkout_phone').val();
			var address = $('#checkout_address').val();
			var form = $('<form method="POST" action="checkout_process.php"></form>');
			form.append('<input type="hidden" name="phone" value="' + phone + '">');
			form.append('<input type="hidden" name="address" value="' + address + '">');
			form.append('<input type="hidden" name="payment_method" value="khalti">');
			$('body').append(form);
			form.submit();
		}
	});

	$('#esewa_submit').click(function(){
		var esewaId = $('#esewa_id').val();
		var password = $('#esewa_password').val();
		
		if(!esewaId || !password){
			alert('Please enter eSewa ID and Password');
			return;
		}
		
		$('#esewaModal').modal('hide');
		$('#esewaOtpModal').modal('show');
	});

	$('#esewa_verify').click(function(){
		var otp = $('#esewa_otp').val();
		
		if(otp !== '123456'){
			alert('Invalid OTP. Please use 123456 for demo.');
			return;
		}
		
		var phone = $('#checkout_phone').val();
		var address = $('#checkout_address').val();
		
		var form = $('<form method="POST" action="checkout_process.php"></form>');
		form.append('<input type="hidden" name="phone" value="' + phone + '">');
		form.append('<input type="hidden" name="address" value="' + address + '">');
		form.append('<input type="hidden" name="payment_method" value="esewa">');
		$('body').append(form);
		form.submit();
	});

	$('.payment-option').hover(function(){
		$(this).css('border-color', 'var(--primary)');
	}, function(){
		$(this).css('border-color', 'var(--border)');
	});

});

function getDetails(){
	$.ajax({
		type: 'POST',
		url: 'cart_details.php',
		dataType: 'json',
		success: function(response){
			$('#tbody').html(response);
			getCart();
		}
	});
}

function getTotal(){
	$.ajax({
		type: 'POST',
		url: 'cart_total.php',
		dataType: 'json',
		success:function(response){
			total = response;
			$('#total_amount').text('Rs. ' + parseFloat(response).toFixed(2));
		}
	});
}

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
<!-- Paypal Express -->
<script>
paypal.Button.render({
    env: 'sandbox', // change for production if app is live,

	client: {
        sandbox:    'ASb1ZbVxG5ZFzCWLdYLi_d1-k5rmSjvBZhxP2etCxBKXaJHxPba13JJD_D3dTNriRbAv3Kp_72cgDvaZ',
        //production: 'AaBHKJFEej4V6yaArjzSx9cuf-UYesQYKqynQVCdBlKuZKawDDzFyuQdidPOBSGEhWaNQnnvfzuFB9SM'
    },

    commit: true, // Show a 'Pay Now' button

    style: {
    	color: 'gold',
    	size: 'small'
    },

    payment: function(data, actions) {
        return actions.payment.create({
            payment: {
                transactions: [
                    {
                    	//total purchase
                        amount: { 
                        	total: total, 
                        	currency: 'USD' 
                        }
                    }
                ]
            }
        });
    },

    onAuthorize: function(data, actions) {
        return actions.payment.execute().then(function(payment) {
			window.location = 'sales.php?pay='+payment.id;
        });
    },

}, '#paypal-button');
</script>
</body>
</html>