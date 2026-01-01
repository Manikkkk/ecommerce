<?php include 'includes/session.php'; ?>
<?php
  if(isset($_SESSION['user'])){
    header('location: cart_view.php');
  }
?>
<?php include 'includes/header.php'; ?>
<body style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center;">

<div style="background: white; padding: 3rem; border-radius: 1rem; box-shadow: var(--shadow-lg); width: 100%; max-width: 400px;">
	<div style="text-align: center; margin-bottom: 2rem;">
		<h2 style="color: var(--primary); font-weight: 700; margin-bottom: 0.5rem;">Welcome Back</h2>
		<p style="color: var(--text-light);">Sign in to your account</p>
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
	
	<form action="verify.php" method="POST">
		<div class="form-group">
			<label class="form-label">Email Address</label>
			<input type="email" class="form-input" name="email" placeholder="Enter your email" required>
		</div>
		
		<div class="form-group">
			<label class="form-label">Password</label>
			<input type="password" class="form-input" name="password" placeholder="Enter your password" required>
		</div>
		
		<button type="submit" class="btn btn-primary" name="login" style="width: 100%; margin-bottom: 1rem;">
			<i class="fas fa-sign-in-alt"></i> Log In
		</button>
	</form>
	
	<div style="text-align: center; margin-top: 1.5rem;">
		<a href="password_forgot.php" style="color: var(--primary); text-decoration: none;">Forgot Password?</a><br><br>
		<a href="signup.php" style="color: var(--primary); text-decoration: none;">Create New Account</a><br><br>
		<a href="index.php" style="color: var(--text-light); text-decoration: none;">
			<i class="fas fa-home"></i> Back to Home
		</a>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>