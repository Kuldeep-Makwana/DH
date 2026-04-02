<?php
include 'config.php';
include 'includes/header.php'; // Header include

// Remove item from cart
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// Update quantity (from Update Cart button)
if (isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $qty = intval($qty);
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}

// Fetch cart items
$cartItems = $_SESSION['cart'] ?? [];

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
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/cart.css">

<div class="cart-container">
  <!-- Cart Items -->
  <div class="cart-items">
    <h2>Your Cart <i class="fa-solid fa-cart-shopping"></i></h2>

    <?php if (empty($cartItems)) { ?>
      <div class="empty">
        <h3>Your cart is empty</h3>
        <a href="index.php" class="checkout-btn">Continue Shopping</a>
      </div>
    <?php } else { ?>
      <form method="post" id="cart-form">
        <?php foreach ($cartItems as $id => $item) { ?>
        <div class="cart-item" id="item_<?= $id ?>">
          <img src="<?= htmlspecialchars($item['image']); ?>" alt="Product">
          <div class="item-details">
            <h4><?= htmlspecialchars($item['name']); ?></h4>
            <p>₹<?= number_format($item['price'],2); ?></p>
          </div>
          <div class="item-actions">
            <button type="button" class="qty-btn minus" onclick="adjustQty(<?= $id ?>, -1)">-</button>
            <input type="number" name="qty[<?= $id ?>]" id="qty_<?= $id ?>" value="<?= $item['quantity']; ?>" min="0" readonly style="border:none;text-align:right;width:40px;background:#f5f5f5;">
            <button type="button" class="qty-btn plus" onclick="adjustQty(<?= $id ?>, 1)">+</button>
            <span id="price_<?= $id ?>" data-unit="<?= $item['price'] ?>">₹<?= $item['price'] * $item['quantity']; ?></span>
          </div>
        </div>
        <?php } ?>
        <button type="submit" name="update_qty" class="checkout-btn" style="margin-top:20px;">
          <i class="fa-solid fa-pen-to-square"></i> Update Cart
        </button>
      </form>
    <?php } ?>
  </div>

  <!-- Cart Summary -->
  <?php if (!empty($cartItems)) { ?>
  <div class="cart-summary" id="cart-summary">
    <h3><i class="fa-solid fa-list-check"></i> Order Summary </h3>
    <div class="summary-line"><span>Subtotal</span><span id="summary-subtotal">₹<?= $totals['subtotal']; ?></span></div>
    <div class="summary-line"><span>Discount</span><span id="summary-discount">- ₹<?= $totals['discount']; ?></span></div>
    <div class="summary-line"><span>Shipping</span><span id="summary-shipping"><?= ($totals['shipping']==0)?"Free":"₹".$totals['shipping']; ?></span></div>
    <hr>
    <div class="summary-line"><strong>Total</strong><strong id="summary-total">₹<?= $totals['total']; ?></strong></div>
    <a href="checkout.php" class="checkout-btn"><i class="fa-solid fa-credit-card"></i> Proceed to Checkout</a>
  </div>
  <?php } ?>
</div>

<script>
// JS for live update
let cartItems = <?= json_encode($cartItems); ?>;

function calculateTotals() {
    let subtotal = 0;
    for (let key in cartItems) {
        subtotal += cartItems[key].price * cartItems[key].quantity;
    }
    let discount = subtotal > 2000 ? 200 : 0;
    let shipping = subtotal > 1000 ? 0 : 100;
    let total = subtotal - discount + shipping;

    document.getElementById('summary-subtotal').textContent = '₹' + subtotal;
    document.getElementById('summary-discount').textContent = '- ₹' + discount;
    document.getElementById('summary-shipping').textContent = shipping == 0 ? 'Free' : '₹' + shipping;
    document.getElementById('summary-total').textContent = '₹' + total;
}

function adjustQty(id, change) {
    if (!cartItems[id]) return;
    cartItems[id].quantity += change;

    if (cartItems[id].quantity <= 0) {
        // Remove item
        delete cartItems[id];
        const el = document.getElementById('item_' + id);
        if (el) el.remove();
    } else {
        // Update input and price
        const input = document.getElementById('qty_' + id);
        input.value = cartItems[id].quantity;

        const priceSpan = document.getElementById('price_' + id);
        const unitPrice = parseFloat(priceSpan.dataset.unit);
        priceSpan.textContent = '₹' + (unitPrice * cartItems[id].quantity);
    }

    calculateTotals();
}
</script>

<?php include 'includes/footer.php'; ?>
