<?php
include 'config.php';

if(isset($_POST['id']) && isset($_POST['quantity'])) {
    $id = intval($_POST['id']);
    $qty = intval($_POST['quantity']);

    if(isset($_SESSION['cart'][$id])) {
        if($qty <= 0) {
            unset($_SESSION['cart'][$id]); // remove item
        } else {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        }
    }
}
?>
