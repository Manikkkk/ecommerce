<header class="modern-header">
  <div class="header-content">
    <a href="index.php" class="logo">
      <i class="fas fa-store"></i> Elextronic Shore
    </a>
    
    <nav>
      <ul class="nav-menu">
        <li><a href="index.php">Home</a></li>
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">Categories</a>
          <ul class="dropdown-menu">
            <?php
            $conn = $pdo->open();
            $stmt = $conn->prepare("SELECT * FROM category");
            $stmt->execute();
            foreach($stmt as $cat){
              echo '<li><a class="dropdown-item" href="category.php?category='.$cat['cat_slug'].'">'.$cat['name'].'</a></li>';
            }
            $pdo->close();
            ?>
          </ul>
        </li>
        <li><a href="search.php">Search</a></li>
      </ul>
    </nav>
    
    <div class="header-actions">
      <div class="cart-icon">
        <a href="cart_view.php" class="btn btn-outline">
          <i class="fas fa-shopping-cart"></i>
          <span class="cart-count" id="cart_menu">0</span>
        </a>
      </div>
      
      <?php if(isset($_SESSION['user'])): ?>
        <a href="orders.php" class="btn btn-outline">
          <i class="fas fa-box"></i> Orders
        </a>
        <div class="dropdown">
          <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="fas fa-user"></i> <?php echo $user['firstname']; ?>
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
            <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
          </ul>
        </div>
      <?php else: ?>
        <a href="login.php" class="btn btn-outline">Login</a>
        <a href="signup.php" class="btn btn-primary">Sign Up</a>
      <?php endif; ?>
    </div>
  </div>
</header>