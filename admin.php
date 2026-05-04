<?php
session_start();

// SECURITY CHECK
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// CONNECT TO DATABASE
$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

// FETCH THE ORDERS
$sql = "SELECT * FROM orders ORDER BY order_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - Amos Garden Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { padding: 50px 80px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #1b4332; color: white; }
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 13px; font-weight: bold; white-space: nowrap; }
        .btn-action { color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold; white-space: nowrap; display: inline-block; }
        .btn-action:hover { opacity: 0.8; }
    </style>
</head>
<body style="background-color: #f4f7f6;">
    
    <nav class="navbar" style="border-bottom: 3px solid #1b4332;">
        <div class="logo" style="color: #1b4332;"> Amos Garden Admin</div>
        <ul class="nav-links">
            <li><a href="admin.php" class="active" style="color:#1b4332; font-weight:bold;"> Orders</a></li>
            <li><a href="inventory.php"> Inventory</a></li>
            <li><a href="index.php">View Public Shop</a></li>
            <li><a href="customers.php"> Customers</a></li>
            <li><a href="logout.php" style="color: #e63946;"> Logout</a></li>
            
        </ul>
    </nav>

    <div class="admin-container">
        <h2 style="color: #1b4332;">Recent Customer Orders</h2>
        <p style="margin-bottom: 20px;">Manage order fulfillment stages below.</p>
        
        <?php
        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>Order ID</th><th>Customer Name</th><th>Order Type</th><th>Address</th><th>Total</th><th>Date</th><th>Status</th><th>Action</th></tr>";
            
            while($row = $result->fetch_assoc()) {
                // Determine the current status (default to Pending if empty)
                $status = isset($row['status']) ? $row['status'] : 'Pending';

                echo "<tr>";
echo "<td><strong>#" . $row['id'] . "</strong></td>";

// We format the Customer column to neatly stack Name, Phone, and Email
echo "<td>";
echo "<strong style='font-size:15px;'>" . $row['customer_name'] . "</strong><br>";
// We check if the phone/email exists (in case you have older test orders without them)
if (!empty($row['phone'])) echo "<span style='font-size:13px; color:#555;'> " . $row['phone'] . "</span><br>";
if (!empty($row['email'])) echo "<span style='font-size:13px; color:#555;'> " . $row['email'] . "</span>";
echo "</td>";

echo "<td><strong>" . (isset($row['order_type']) ? $row['order_type'] : 'Delivery') . "</strong></td>";
                echo "<td>" . $row['delivery_address'] . "</td>";
                echo "<td><strong>₱" . number_format($row['total_amount'], 2) . "</strong></td>";
                echo "<td>" . date('M d, y', strtotime($row['order_date'])) . "</td>";
                
                // --- COLUMN 1: DYNAMIC STATUS BADGE ---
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

                // --- COLUMN 2: DYNAMIC ACTION BUTTON ---
                echo "<td>";
                if ($status == 'Pending') {
                    // Send to next stage -> Preparing
                    echo "<a href='update_order.php?id=" . $row['id'] . "&status=Preparing' class='btn-action' style='background-color:#fd7e14;'>Start Preparing</a>";
                } elseif ($status == 'Preparing') {
                    // Send to next stage -> Ready to Deliver
                    echo "<a href='update_order.php?id=" . $row['id'] . "&status=Ready to Deliver' class='btn-action' style='background-color:#228be6;'>Ready to Deliver</a>";
                } elseif ($status == 'Ready to Deliver') {
                    // Send to next stage -> Delivering
                    echo "<a href='update_order.php?id=" . $row['id'] . "&status=Delivering' class='btn-action' style='background-color:#ae3ec9;'>Start Delivering</a>";
                } elseif ($status == 'Delivering') {
                    // Send to final stage -> Delivered
                    echo "<a href='update_order.php?id=" . $row['id'] . "&status=Delivered' class='btn-action' style='background-color:#40c057;'>✔️ Mark Delivered</a>";
                } else {
                    echo "<span style='color: #aaa; font-size: 13px; font-weight:bold;'>Done</span>";
                }
                echo "</td>";

                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='background: white; padding: 20px; border-radius: 8px;'>No orders yet.</p>";
        }
        ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>