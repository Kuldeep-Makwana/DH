
<?php
include 'config.php';
?>

<?php
$cart_count = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $cart_count = array_sum(array_column($_SESSION['cart'], 'quantity'));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <title>Deal Hut - Home</title>
</head>

<header>
  <div class="logo">Deal Hut</div>
  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="#">Lighting</a></li>
      <li><a href="#">Gifts</a></li>
      <li><a href="#">Soft Toys</a></li>
      <li><a href="#">About</a></li>
      <li><a href="#">Contact</a></li>
    </ul>
  </nav>
  <div class="icons">
    <!-- Search Bar -->
    <div class="search-bar">
      <form action="search.php" method="GET">
        <input type="text" name="search" placeholder="Search..." required>
        <button type="submit"><i class="fa fa-search"></i></button>
      </form>
    </div>

    <!-- Cart Icon -->
    <a href="cart.php" title="View Cart" class="cart-link">
      <i class="fa fa-shopping-cart"></i>
      <?php if ($cart_count > 0): ?>
        <span class="cart-count"><?= $cart_count ?></span>
      <?php endif; ?>
    </a>

    <!-- User Icon -->
    <a href="login.php" title="User Login">
      <i class="fa fa-user"></i>
    </a>
  </div>
</header>

<body>
