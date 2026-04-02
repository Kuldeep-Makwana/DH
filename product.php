<?php
session_start();
include 'config.php';
include 'includes/header.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid product!");
}

$product_id = intval($_GET['id']);

// ---- Add to Cart Logic ----
if (isset($_POST['add_cart'])) {
    $check_sql = "SELECT * FROM products WHERE id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $product_id);
    $check_stmt->execute();
    $check_res = $check_stmt->get_result();
    $product = $check_res->fetch_assoc();

    if ($product && $product['stock'] > 0) {
        // Stock reduce
        $update_sql = "UPDATE products SET stock = stock - 1 WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $product_id);
        $update_stmt->execute();

        // Cart me add
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$product_id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
        }

        // Redirect with toast
        header("Location: product.php?id=$product_id&toast=success");
        exit;
    } else {
        header("Location: product.php?id=$product_id&toast=outofstock");
        exit;
    }
}

// ---- Fetch Product ----
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found!");
}

// ---- Fetch Related Products (any matching tag) ----
$related = [];
if (!empty($product['tags'])) {
    $tags = explode(",", $product['tags']);
    $conditions = [];
    foreach ($tags as $tag) {
        $tag = trim($tag);
        if (!empty($tag)) {
            $conditions[] = "tags LIKE '%" . $conn->real_escape_string($tag) . "%'";
        }
    }
    if (!empty($conditions)) {
        $tagSQL = implode(" OR ", $conditions);
        $related_sql = "SELECT * FROM products WHERE ($tagSQL) AND id != $product_id LIMIT 4";
        $related = $conn->query($related_sql);
    }
}

// ---- Cart Count ----
$cart_count = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $cart_count = array_sum(array_column($_SESSION['cart'], 'quantity'));
}
?>

<link rel="stylesheet" href="assets/css/product.css">

<style>
/* Toast Notification */
.toast {
  visibility: hidden;
  min-width: 250px;
  margin-left: -125px;
  background-color: #333;
  color: #fff;
  text-align: center;
  border-radius: 8px;
  padding: 16px;
  position: fixed;
  z-index: 9999;
  left: 50%;
  bottom: 30px;
  font-size: 1rem;
  opacity: 0;
  transition: opacity 0.5s, bottom 0.5s;
}
.toast.show {
  visibility: visible;
  opacity: 1;
  bottom: 50px;
}
.toast.success { background-color: #28a745; }
.toast.error { background-color: #dc3545; }

.cart-link {
  position: relative;
  font-size: 18px;
  text-decoration: none;
  color: black;
}
.cart-count {
  background: red;
  color: white;
  border-radius: 50%;
  padding: 5px 8px;
  font-size: 10px;
  position: absolute;
  top: -10px;
  right: -15px;
}
</style>

<main>
  <!-- Product Detail -->
  <section class="product-container">
    <div class="gallery">
      <img src="assets/uploads/<?= htmlspecialchars($product['image']) ?>" class="main-img" id="main-img" alt="">
      <div class="thumbnails">
        <img src="assets/uploads/<?= htmlspecialchars($product['image']) ?>" class="active" onclick="changeImage(this)">
      </div>
    </div>

    <div class="details">
      <h1><?= htmlspecialchars($product['name']) ?></h1>
      <p class="price">₹<?= number_format($product['price'], 2) ?></p>

      <p class="stock">
        <?php if ($product['stock'] > 0): ?>
          In Stock (<?= $product['stock'] ?> left)
        <?php else: ?>
          <span style="color:red;">Out of Stock</span>
        <?php endif; ?>
      </p>

      <div class="buttons">
        <?php if ($product['stock'] > 0): ?>
          <form method="post" action="">
            <button type="submit" name="add_cart" class="add-cart">Add to Cart</button>
          </form>
        <?php endif; ?>
        <button class="buy-now">Buy Now</button>
      </div>
    </div>
  </section>

  <!-- Description -->
  <section class="description">
    <h2>Product Description</h2>
    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
  </section>

  <!-- Reviews (Static) -->
  <section class="reviews">
    <h2>Customer Reviews</h2>
    <div class="review">
      <strong>Rohan ⭐⭐⭐⭐</strong>
      <p>Great product, good lighting and looks premium!</p>
    </div>
    <div class="review">
      <strong>Anita ⭐⭐⭐⭐⭐</strong>
      <p>Loved it. Perfect for my study table.</p>
    </div>
  </section>

  <!-- Related Products -->
  <section class="related">
    <h2>Related Products</h2>
    <div class="products">
      <?php if ($related && $related->num_rows > 0): ?>
        <?php while($row = $related->fetch_assoc()): ?>
          <div class="product">
            <a href="product.php?id=<?= $row['id'] ?>">
              <img src="assets/uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
            </a>
            <h4><?= htmlspecialchars($row['name']) ?></h4>
            <p>₹<?= number_format($row['price'], 2) ?></p>
            <form method="post" action="">
              <input type="hidden" name="add_cart" value="1">
              <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
              <button type="submit">Add to Cart</button>
            </form>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No related products found.</p>
      <?php endif; ?>
    </div>
  </section>
</main>

<!-- Toast -->
<div id="toast" class="toast"></div>

<script>
function changeImage(el){
  document.getElementById("main-img").src = el.src;
  document.querySelectorAll(".thumbnails img").forEach(img=>img.classList.remove("active"));
  el.classList.add("active");
}

// Toast popup function
function showToast(message, type="success") {
  var toast = document.getElementById("toast");
  toast.className = "toast " + type;
  toast.textContent = message;
  toast.classList.add("show");
  setTimeout(() => {
    toast.classList.remove("show");
  }, 4000); // 4 seconds
}

// Show toast based on URL param
<?php if (isset($_GET['toast'])): ?>
  <?php if ($_GET['toast'] === "success"): ?>
    showToast("Item added to cart successfully.", "success");
  <?php elseif ($_GET['toast'] === "outofstock"): ?>
    showToast("Sorry, this product is out of stock.", "error");
  <?php endif; ?>
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
