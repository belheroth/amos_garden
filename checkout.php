<?php
session_start();

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

$order_placed = false;

// --- NEW: Fetch customer data if they are logged in to auto-fill the form ---
$autofill_first = "";
$autofill_last = "";
$autofill_email = "";

if (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true) {
    $cust_stmt = $conn->prepare("SELECT full_name, email FROM customers WHERE id = ?");
    $cust_stmt->bind_param("i", $_SESSION['customer_id']);
    $cust_stmt->execute();
    $cust_res = $cust_stmt->get_result();
    
    if ($cust_res->num_rows > 0) {
        $cust_data = $cust_res->fetch_assoc();
        $autofill_email = $cust_data['email'];
        
        // Split their full name into first and last name
        $name_parts = explode(" ", $cust_data['full_name'], 2);
        $autofill_first = $name_parts[0];
        $autofill_last = isset($name_parts[1]) ? $name_parts[1] : "";
    }
    $cust_stmt->close();
}
// --------------------------------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $full_name = trim($first_name . " " . $last_name);

    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $order_type = $_POST['order_type'];
    
    if ($order_type == 'Pickup') {
        $address = "Store Pickup"; 
    } else {
        $street = $_POST['street_address'];
        $apt = $_POST['apt_suite'];
        $city = $_POST['city'];
        
        if (!empty($apt)) {
            $address = $street . ", Unit/Apt: " . $apt . ", " . $city;
        } else {
            $address = $street . ", " . $city;
        }
    }
    
    $total_amount = 0;
    foreach ($_SESSION['cart'] as $id => $quantity) {
        $sql = "SELECT price FROM products WHERE id = " . $id;
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $total_amount += ($row['price'] * $quantity);
        }
    }

    $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, email, delivery_address, total_amount, order_type) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssds", $full_name, $phone, $email, $address, $total_amount, $order_type);
    
    if ($stmt->execute()) {
        $order_placed = true;
        $_SESSION['cart'] = array(); 
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Amos Garden</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-container { padding: 50px 80px; max-width: 650px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b4332; font-size: 14px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 15px; }
        .success-msg { background-color: #eef7f4; border: 2px solid #52b788; padding: 20px; border-radius: 8px; text-align: center; }
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
    </style>
</head>
<body style="background-color: #f8fbf9;">
    
    <nav class="navbar">
        <div class="logo"> Amos Garden</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="plant_doctor.php" style="color: #52b788; font-weight: bold;">Plant Doctor</a></li>
        </ul>
    </nav>
<button onclick="window.history.back();" class="btn-back">← Go Back</button>
    <div class="checkout-container">
        <?php if ($order_placed): ?>
            <div class="success-msg">
                <h2> Order Placed Successfully!</h2>
                <p>Thank you for shopping with Amos Garden.</p>
                <br>
                <a href="my_account.php" class="btn-primary" style="text-decoration:none;">View My Order History</a>
            </div>
        <?php else: ?>

            <h2 style="color: #1b4332; margin-bottom: 5px;">Checkout Details</h2>
            <p style="margin-bottom: 25px; color: #555;">Please enter your contact and delivery information.</p>
            
            <form method="POST" action="checkout.php" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                
                <h3 style="margin-bottom: 15px; font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Contact Information</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" required value="<?php echo htmlspecialchars($autofill_first); ?>" placeholder="Juan">
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" required value="<?php echo htmlspecialchars($autofill_last); ?>" placeholder="Dela Cruz">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Mobile Number *</label>
                        <input type="tel" name="phone" required placeholder="0917-123-4567">
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" required value="<?php echo htmlspecialchars($autofill_email); ?>" placeholder="juan@example.com">
                    </div>
                </div>

                <h3 style="margin-top: 20px; margin-bottom: 15px; font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Delivery Options</h3>

                <div class="form-group">
                    <label>Order Type</label>
                    <select id="order_type" name="order_type" onchange="toggleAddress()">
                        <option value="Delivery">Deliver to my address</option>
                        <option value="Pickup">I will pick it up at the shop</option>
                    </select>
                </div>
                
                <div id="pickup_address_box" style="display: none; background-color: #eef7f4; padding: 15px; border-radius: 6px; border: 1px solid #52b788; margin-bottom: 20px;">
                    <h4 style="color: #1b4332; margin-bottom: 5px;">📍 Amos Garden Pickup Location</h4>
                    <p style="color: #333; font-size: 14px; line-height: 1.5;">
                        <strong>Main Store & Greenhouse</strong><br>
                        123 Green Avenue, Barangay BF Homes<br>
                        Parañaque City, Metro Manila
                    </p>
                </div>

                <div id="address_box">
                    <div class="form-group">
                        <label>Street Address *</label>
                        <input type="text" id="street_address" name="street_address" required placeholder="House number and street name">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Apartment, suite, unit, etc. (Optional)</label>
                            <input type="text" name="apt_suite" placeholder="Appt 2B">
                        </div>
                        <div class="form-group">
                            <label>Town / City *</label>
                            <input type="text" id="city" name="city" required value="Parañaque City">
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 10px; font-size: 18px;">Complete Order</button>
            </form>

            <script>
                function toggleAddress() {
                    var orderType = document.getElementById("order_type").value;
                    var addressBox = document.getElementById("address_box");
                    var pickupBox = document.getElementById("pickup_address_box");
                    var streetInput = document.getElementById("street_address");
                    var cityInput = document.getElementById("city");

                    if (orderType === "Pickup") {
                        addressBox.style.display = "none";
                        pickupBox.style.display = "block";
                        streetInput.removeAttribute("required");
                        cityInput.removeAttribute("required");
                    } else {
                        addressBox.style.display = "block";
                        pickupBox.style.display = "none";
                        streetInput.setAttribute("required", "required");
                        cityInput.setAttribute("required", "required");
                    }
                }
            </script>

        <?php endif; ?>
    </div>

</body>
</html>
<?php $conn->close(); ?>