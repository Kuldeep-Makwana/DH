<?php
include 'config.php';
include 'includes/header.php';

// Get cart items
$cartItems = $_SESSION['cart'] ?? [];

// Redirect if cart empty
if (empty($cartItems)) {
    header("Location: cart.php");
    exit;
}

// Function to calculate totals
function calculate_totals($items) {
    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    $discount = ($subtotal > 2000) ? 200 : 0;
    $shipping = ($subtotal > 1000) ? 0 : 100;
    $total = $subtotal - $discount + $shipping;
    return ['subtotal'=>$subtotal,'discount'=>$discount,'shipping'=>$shipping,'total'=>$total];
}

$totals = calculate_totals($cartItems);

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $address = htmlspecialchars($_POST['address']);
    $city = htmlspecialchars($_POST['city']);
    $zip = htmlspecialchars($_POST['zip']);
    $payment = htmlspecialchars($_POST['payment']);
    $total_amount = $totals['total'];

    // Example: if user login system hai
    $user_id = $_SESSION['user_id'] ?? NULL;

    // 1️⃣ Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (user_id, name, email, phone, address, city, zip, payment_method, total_amount) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssssd", $user_id, $name, $email, $phone, $address, $city, $zip, $payment, $total_amount);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // 2️⃣ Insert order items
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cartItems as $id => $item) {
        $stmt->bind_param("iiid", $order_id, $id, $item['quantity'], $item['price']);
        $stmt->execute();
    }
    $stmt->close();

    // 3️⃣ Clear cart
    $_SESSION['cart'] = [];

    // 4️⃣ Set success flag
    $_SESSION['order_success'] = true;

    header("Location: checkout.php");
    exit;
}
?>

<link rel="stylesheet" href="assets/css/checkout.css">

<!-- ✅ Toast Popup -->
<div id="toast" class="toast">✅ Thank you for your order!</div>
<style>
.toast {
  visibility: hidden;
  min-width: 250px;
  background-color: #16a34a;
  color: #fff;
  text-align: center;
  border-radius: 8px;
  padding: 14px;
  position: fixed;
  z-index: 9999;
  left: 50%;
  top: 20px;
  transform: translateX(-50%);
  font-size: 16px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  opacity: 0;
  transition: opacity 0.5s, top 0.5s;
}
.toast.show {
  visibility: visible;
  opacity: 1;
  top: 40px;
}
</style>

<div class="checkout-container">
  <h2>Checkout</h2>
  <div class="checkout-grid">

    <!-- Billing Details -->
    <div class="billing">
      <h3><i class="fa-solid fa-user"></i> Billing Details</h3>
      <form id="checkout-form" method="post" onsubmit="return validateForm(event)">

        <div class="form-grid">
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
          </div>
        </div>

        <div class="form-grid">
          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" required>
          </div>
          <div class="form-group">
            <label>ZIP Code</label>
            <input type="text" name="zip" required>
          </div>
        </div>

        <div class="form-group">
          <label>Address</label>
          <textarea name="address" required></textarea>
        </div>

        <div class="form-group">
          <label>City</label>
          <input type="text" name="city" required>
        </div>

        <!-- Payment Methods -->
        <div class="form-group">
            <label>Payment Method</label>
            <div class="payment-options">
                <div class="payment-option">
                  <input type="radio" id="cod" name="payment" value="cod" required>
                  <label for="cod">Cash on Delivery</label>
                </div>
                <div class="payment-option">
                  <input type="radio" id="card" name="payment" value="card">
                  <label for="card">Credit/Debit Card</label>
                </div>
                <div class="payment-option">
                  <input type="radio" id="upi" name="payment" value="upi">
                  <label for="upi">UPI</label>
                </div>
            </div>
        </div>

        <button type="submit" name="place_order" class="checkout-btn">
          <i class="fa-solid fa-bag-shopping"></i> Place Order
        </button>
      </form>
    </div>

    <!-- Order Summary -->
    <div class="order-summary">
      <h3><i class="fa-solid fa-list-check"></i> Order Summary</h3>
      <?php foreach ($cartItems as $id => $item) { ?>
        <div class="summary-item">
          <span><?= htmlspecialchars($item['name']); ?> (x<?= $item['quantity']; ?>)</span>
          <span>₹<?= $item['price'] * $item['quantity']; ?></span>
        </div>
      <?php } ?>
      <hr>
      <div class="summary-line"><span>Subtotal</span><span>₹<?= $totals['subtotal']; ?></span></div>
      <div class="summary-line"><span>Discount</span><span>- ₹<?= $totals['discount']; ?></span></div>
      <div class="summary-line"><span>Shipping</span><span><?= ($totals['shipping']==0)?"Free":"₹".$totals['shipping']; ?></span></div>
      <hr>
      <div class="summary-line total"><strong>Total</strong><strong>₹<?= $totals['total']; ?></strong></div>
    </div>

  </div>
</div>

<script>
// ✅ Client-side validation
function validateForm(event) {
  const form = document.getElementById("checkout-form");
  const name = form.name.value.trim();
  const email = form.email.value.trim();
  const phone = form.phone.value.trim();
  const zip = form.zip.value.trim();
  const address = form.address.value.trim();
  const city = form.city.value.trim();
  const payment = form.payment.value;

  if (!name || !email || !phone || !zip || !address || !city || !payment) {
    alert("⚠️ Please fill all fields.");
    event.preventDefault();
    return false;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    alert("⚠️ Invalid email format.");
    event.preventDefault();
    return false;
  }
  if (!/^\d{10}$/.test(phone)) {
    alert("⚠️ Phone number must be 10 digits.");
    event.preventDefault();
    return false;
  }
  return true;
}

// ✅ Show toast if order success
window.addEventListener("DOMContentLoaded", () => {
  <?php if (isset($_SESSION['order_success'])) { ?>
    let toast = document.getElementById("toast");
    toast.classList.add("show");
    setTimeout(() => {
      toast.classList.remove("show");
    }, 5000);
    <?php unset($_SESSION['order_success']); ?>
  <?php } ?>
});
</script>

<?php include 'includes/footer.php'; ?>
