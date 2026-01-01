<?php include 'includes/session.php'; ?>
<?php
  if(isset($_SESSION['user'])){
    header('location: cart_view.php');
  }

  if(isset($_SESSION['captcha'])){
    $now = time();
    if($now >= $_SESSION['captcha']){
      unset($_SESSION['captcha']);
    }
  }

?>
<?php include 'includes/header.php'; ?>
<body style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 0;">

<div style="background: white; padding: 3rem; border-radius: 1rem; box-shadow: var(--shadow-lg); width: 100%; max-width: 500px;">
	<div style="text-align: center; margin-bottom: 2rem;">
		<h2 style="color: var(--primary); font-weight: 700; margin-bottom: 0.5rem;">Create Account</h2>
		<p style="color: var(--text-light);">Sign up to start shopping</p>
	</div>
	
	<?php
		if(isset($_SESSION['error'])){
			echo "<div class='alert alert-danger text-center'>".$_SESSION['error']."</div>";
			unset($_SESSION['error']);
		}
		if(isset($_SESSION['success'])){
			echo "<div class='alert alert-success text-center'>".$_SESSION['success']."</div>";
			unset($_SESSION['success']);
		}
	?>
	
	<form action="register.php" method="POST">
		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<label class="form-label">First Name</label>
					<input type="text" class="form-input" name="firstname" placeholder="Enter first name" pattern="[A-Za-z]+" title="Only alphabets allowed" value="<?php echo (isset($_SESSION['firstname'])) ? $_SESSION['firstname'] : '' ?>" required>
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label class="form-label">Last Name</label>
					<input type="text" class="form-input" name="lastname" placeholder="Enter last name" pattern="[A-Za-z]+" title="Only alphabets allowed" value="<?php echo (isset($_SESSION['lastname'])) ? $_SESSION['lastname'] : '' ?>" required>
				</div>
			</div>
		</div>
		
		<div class="form-group">
			<label class="form-label">Email Address</label>
			<input type="email" class="form-input" name="email" placeholder="Enter your email" value="<?php echo (isset($_SESSION['email'])) ? $_SESSION['email'] : '' ?>" required>
		</div>
		
		<div class="form-group">
			<label class="form-label">Password</label>
			<input type="password" class="form-input" name="password" placeholder="Create password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters" required>
			<small style="color: var(--text-light);">Min 8 characters, 1 uppercase, 1 lowercase, 1 number</small>
		</div>
		
		<div class="form-group">
			<label class="form-label">Confirm Password</label>
			<input type="password" class="form-input" name="repassword" placeholder="Confirm password" required>
		</div>
		
		<button type="submit" class="btn btn-primary" name="signup" style="width: 100%; margin-bottom: 1rem;">
			<i class="fas fa-user-plus"></i> Create Account
		</button>
	</form>
	
	<div style="text-align: center; margin-top: 1.5rem;">
		<a href="login.php" style="color: var(--primary); text-decoration: none;">Already have an account? Login</a><br><br>
		<a href="index.php" style="color: var(--text-light); text-decoration: none;">
			<i class="fas fa-home"></i> Back to Home
		</a>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>