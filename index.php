<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="assets/css/home.css">
<!-- Hero Banner -->
<section class="hero">
  <div class="hero-content">
    <h1>Big Sale on Lightings</h1>
    <p>Flat 30% Off on New Arrivals</p>
    <button onclick="window.location.href='products.php'">Shop Now</button>
  </div>
</section>

<!-- Categories -->
<section class="categories">
<?php
$cat_sql = "SELECT * FROM categories";
$cat_res = $conn->query($cat_sql);
if($cat_res->num_rows > 0){
    while($cat = $cat_res->fetch_assoc()){
        echo "
        <div class='cat-card'>
            <img src='assets/images/{$cat['name']}.png' alt='{$cat['name']}'>
            <h3>{$cat['name']}</h3>
            <p>{$cat['description']}</p>
        </div>
        ";
    }
}
?>
</section>

<!-- Products -->
<h2 class="section-title">Products</h2>
<section class="products">
<?php
$prod_sql = "SELECT p.*, c.name as category_name 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             ORDER BY p.created_at DESC LIMIT 12";
$prod_res = $conn->query($prod_sql);
if($prod_res->num_rows > 0){
    while($prod = $prod_res->fetch_assoc()){
        echo "
        <div class='product'>
            <img src='assets/images/{$prod['image']}' alt='{$prod['name']}'>
            <h4>{$prod['name']}</h4>
            <p>₹ {$prod['price']}</p>
            <button onclick=\"window.location.href='cart.php?add={$prod['id']}'\">Add to Cart</button>
        </div>
        ";
    }
}else{
    echo "<p>No products found.</p>";
}
?>
</section>

<?php include 'includes/footer.php'; ?>
