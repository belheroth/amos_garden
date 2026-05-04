<?php
session_start();

// Check if an ID was sent to us
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    
    // If the cart doesn't exist, create it
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    // Add the item to the cart or increase the quantity
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    
    // Tell the JavaScript that it was successful
    echo "Success";
}
?>