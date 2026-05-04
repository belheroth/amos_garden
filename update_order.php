<?php
session_start();

// Security Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Check if an order ID AND a new status were passed in the URL
if (isset($_GET['id']) && isset($_GET['status'])) {
    $order_id = $_GET['id'];
    $new_status = $_GET['status'];

    // Security: Create a list of allowed statuses so no one can inject fake text
    $allowed_statuses = ['Pending', 'Preparing', 'Ready to Deliver', 'Delivering', 'Delivered'];

    if (in_array($new_status, $allowed_statuses)) {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "amos_garden";
        $conn = new mysqli($servername, $username, $password, $database);

        // Update the database to the exact status we clicked
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        $stmt->execute();
        
        $stmt->close();
        $conn->close();
    }
}

// Immediately send the admin back to the dashboard
header("Location: admin.php");
exit();
?>