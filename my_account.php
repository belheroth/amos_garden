<?php
session_start();

// Security: If they aren't logged in as a customer, send them to the login page
if (!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
    header("Location: customer_login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

// 1. Get the logged-in customer's ID from their session
$customer_id = $_SESSION['customer_id'];

// 2. Fetch their email address from the database
$email_stmt = $conn->prepare("SELECT email FROM customers WHERE id = ?");
$email_stmt->bind_param("i", $customer_id);
$email_stmt->execute();
$email_result = $email_stmt->get_result();
$customer_email = $email_result->fetch_assoc()['email'];
$email_stmt->close();

// 3. Fetch all their past and current orders using that email
$order_stmt = $conn->prepare("SELECT * FROM orders WHERE email = ? ORDER BY order_date DESC");
$order_stmt->bind_param("s", $customer_email);
$order_stmt->execute();
$orders = $order_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Amos Garden</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .account-container { padding: 50px 80px; max-width: 1000px; margin: 0 auto; }
        .account-header { background: #1b4332; color: white; padding: 30px; border-radius: 12px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .account-header h2 { margin-bottom: 5px; }
        
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #eef7f4; color: #1b4332; }
        
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: bold; white-space: nowrap; display: inline-block; }
    </style>
</head>
<body style="background-color: #f8fbf9;">
    
    <nav class="navbar">
        <div class="logo"> Amos Garden</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php">Shop</a></li>
            <li><a href="landscaping.php">Landscaping</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="my_account.php" class="active" style="color: #1b4332; font-weight:bold;">Hi, <?php echo $_SESSION['customer_name']; ?>!</a></li>
            <li><a href="customer_logout.php" style="color: #e63946; font-size: 14px;">Logout</a></li>
        </ul>
    </nav>

    <div class="account-container">
        
        <div class="account-header">
            <div>
                <h2>My Profile</h2>
                <p style="color: #eef7f4; margin: 0;">Email: <?php echo $customer_email; ?></p>
            </div>
            <div>
                <a href="shop.php" style="display: inline-block; border: 2px solid white; color: white; padding: 10px 25px; border-radius: 30px; text-decoration: none; font-weight: bold; white-space: nowrap; width: auto;">Continue Shopping</a>
            </div>
        </div>  

        <h3 style="color: #1b4332; margin-bottom: 20px;">My Order History</h3>
        
        <?php
        if ($orders->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>Order ID</th><th>Date Placed</th><th>Delivery / Pickup</th><th>Total Amount</th><th>Live Status</th></tr>";
            
            while($row = $orders->fetch_assoc()) {
                $status = isset($row['status']) ? $row['status'] : 'Pending';

                echo "<tr>";
                echo "<td><strong>#" . $row['id'] . "</strong></td>";
                echo "<td>" . date('M d, Y', strtotime($row['order_date'])) . "</td>";
                
                // Show a nice icon depending on if they chose delivery or pickup
                if ($row['order_type'] == 'Pickup') {
                    echo "<td> Store Pickup</td>";
                } else {
                    echo "<td> Home Delivery</td>";
                }

                echo "<td><strong>₱" . number_format($row['total_amount'], 2) . "</strong></td>";
                
                // Show the exact same tracking badges the Admin sees!
                echo "<td>";
                if ($status == 'Pending') {
                    echo "<span class='status-badge' style='background: #fff3cd; color: #856404;'> Pending</span>";
                } elseif ($status == 'Preparing') {
                    echo "<span class='status-badge' style='background: #ffe8cc; color: #d9480f;'> Preparing</span>";
                } elseif ($status == 'Ready to Deliver') {
                    echo "<span class='status-badge' style='background: #d0ebff; color: #1864ab;'> Ready</span>";
                } elseif ($status == 'Delivering') {
                    echo "<span class='status-badge' style='background: #eebefa; color: #862e9c;'> Delivering</span>";
                } else {
                    echo "<span class='status-badge' style='background: #d4edda; color: #155724;'> Delivered</span>";
                }
                echo "</td>";

                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<div style='background: white; padding: 40px; text-align: center; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);'>";
            echo "<h3 style='color: #1b4332; margin-bottom: 10px;'>No orders yet</h3>";
            echo "<p style='color: #666; margin-bottom: 20px;'>When you purchase plants, you can track them here!</p>";
            echo "<a href='shop.php' class='btn-primary' style='text-decoration:none;'>Start Shopping</a>";
            echo "</div>";
        }
        ?>
    </div>

</body>
</html>
<?php 
$order_stmt->close();
$conn->close(); 
?>