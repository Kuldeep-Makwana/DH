<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';
include 'includes/header.php';

$search = $_GET['search'] ?? '';
$result = false;

if ($search) {
    $like = "%$search%";
    $stmt = $conn->prepare("
        SELECT p.* 
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.name LIKE ? OR c.name LIKE ?
    ");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<link rel="stylesheet" href="assets/css/search.css">

  <!-- Filters & Sorting -->
  <section class="filters-sort">
    <div class="filters">
      <label for="price">Filter by Price:</label>
      <select id="price">
        <option value="all">All</option>
        <option value="500">Under ₹500</option>
        <option value="500-1000">₹500 - ₹1000</option>
        <option value="1000">₹1000+</option>
      </select>

      <label for="rating">Filter by Rating:</label>
      <select id="rating">
        <option value="all">All</option>
        <option value="4">4★ & above</option>
        <option value="3">3★ & above</option>
      </select>
    </div>

    <div class="sort">
      <label for="sort">Sort by:</label>
      <select id="sort">
        <option value="popularity">Popularity</option>
        <option value="low-high">Price: Low to High</option>
        <option value="high-low">Price: High to Low</option>
        <option value="newest">Newest First</option>
      </select>
    </div>
  </section>

<main class="container">
  <!-- <h2>Search Results for "<?= htmlspecialchars($search) ?>"</h2> -->

  <section class="products" id="product-list">
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <div class="product" data-price="<?= $row['price'] ?>" data-rating="4">
              <a href="product.php?id=<?= $row['id'] ?>">
                <img src="assets/uploads/<?= $row['image'] ?>" alt="<?= htmlspecialchars($row['name']) ?>">
              </a>
              <h4><?= htmlspecialchars($row['name']) ?></h4>
              <p>₹<?= number_format($row['price'], 2) ?></p>
              <button>Add to Cart</button>
          </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No products found.</p>
    <?php endif; ?>
  </section>
</main>

<script src="assets/js/search.js"></script>

<?php include 'includes/footer.php'; ?>
