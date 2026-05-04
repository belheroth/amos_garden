<?php
session_start(); // Turn on the session for this page too

// Connect to database again so we can look up the plant names
$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

// If the cart doesn't exist yet, create an empty one
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Check if we are adding a new item to the cart
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $product_id = $_GET['id'];
    
    // If the item is already in the cart, add 1 to the quantity
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        // Otherwise, add it to the cart with a quantity of 1
        $_SESSION['cart'][$product_id] = 1;
    }
}

// Check if we are clearing the cart
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $_SESSION['cart'] = array(); // Empty the basket
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Amos Garden</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* A little extra styling just for the cart table */
        .cart-container { padding: 50px 80px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #52b788; color: white; }
    </style>
</head>
<body>
    
    <nav class="navbar">
        <div class="logo"> Amos Garden</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="plant_doctor.php" style="color: #52b788; font-weight: bold;"> Plant Doctor</a></li>
            <li><a href="cart.php" class="active">Cart</a></li>
        </ul>
    </nav>
<button onclick="window.history.back();" class="btn-back">← Go Back</button>
    <div class="cart-container">
        <h2>Your Shopping Cart</h2>
        
        <?php
        if (empty($_SESSION['cart'])) {
            echo "<p>Your cart is currently empty.</p>";
            echo '<br><a href="index.php" class="btn-primary" style="text-decoration:none;">Go back to Shop</a>';
        } else {
            echo "<table>";
            echo "<tr><th>Plant Name</th><th>Quantity</th><th>Price</th><th>Subtotal</th></tr>";
            
            $total_price = 0;
            
            // Loop through the basket to show what's inside
            foreach ($_SESSION['cart'] as $id => $quantity) {
                // Fetch the specific plant details from the database
                $sql = "SELECT * FROM products WHERE id = " . $id;
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $subtotal = $row['price'] * $quantity;
                    $total_price += $subtotal;
                    
                    echo "<tr>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $quantity . "</td>";
                    echo "<td>₱" . number_format($row['price'], 2) . "</td>";
                    echo "<td>₱" . number_format($subtotal, 2) . "</td>";
                    echo "</tr>";
                }
            }
            
            echo "<tr><td colspan='3' style='text-align:right;'><strong>Total:</strong></td>";
            echo "<td><strong>₱" . number_format($total_price, 2) . "</strong></td></tr>";
            echo "</table>";
            
            echo '<br><br>';
            echo '<a href="cart.php?action=clear" class="btn-outline" style="text-decoration:none; padding:10px 20px;">Clear Cart</a> ';
            echo '<a href="checkout.php" class="btn-primary" style="text-decoration:none; display:inline-block; padding:10px 20px;">Proceed to Checkout</a>';
        }
        
        $conn->close();
        ?>
    </div>

</body>
</html>