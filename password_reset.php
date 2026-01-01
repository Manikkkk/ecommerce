<?php include 'includes/session.php'; ?>
<?php
  if(!isset($_GET['code']) OR !isset($_GET['user'])){
    header('location: index.php');
    exit(); 
  }
?>
<?php include 'includes/header.php'; ?>
<body style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center;">

<div style="background: white; padding: 3rem; border-radius: 1rem; box-shadow: var(--shadow-lg); width: 100%; max-width: 400px;">
	<div style="text-align: center; margin-bottom: 2rem;">
		<i class="fas fa-key" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
		<h2 style="color: var(--primary); font-weight: 700; margin-bottom: 0.5rem;">Reset Password</h2>
		<p style="color: var(--text-light);">Enter your new password</p>
	</div>
	
	<?php
		if(isset($_SESSION['error'])){
			echo "<div class='alert alert-danger text-center'>".$_SESSION['error']."</div>";
			unset($_SESSION['error']);
		}
	?>
	
	<form action="password_new.php?code=<?php echo $_GET['code']; ?>&user=<?php echo $_GET['user']; ?>" method="POST">
		<div class="form-group">
			<label class="form-label">New Password</label>
			<input type="password" class="form-input" name="password" placeholder="Enter new password" required>
		</div>
		
		<div class="form-group">
			<label class="form-label">Confirm Password</label>
			<input type="password" class="form-input" name="repassword" placeholder="Re-enter password" required>
		</div>
		
		<button type="submit" class="btn btn-primary" name="reset" style="width: 100%; margin-bottom: 1rem;">
			<i class="fas fa-check"></i> Reset Password
		</button>
	</form>
	
	<div style="text-align: center; margin-top: 1.5rem;">
		<a href="login.php" style="color: var(--primary); text-decoration: none;">Back to Login</a>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>