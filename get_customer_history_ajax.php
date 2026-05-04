<?php
session_start();

// Security Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    exit("Unauthorized Access");
}

if (isset($_GET['email'])) {
    $email = $_GET['email'];

    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "amos_garden";
    $conn = new mysqli($servername, $username, $password, $database);

    $stmt = $conn->prepare("SELECT * FROM orders WHERE email = ? ORDER BY order_date DESC");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>";
        echo "<tr><th style='padding: 10px; background: #1b4332; color: white; text-align: left;'>Order ID</th><th style='padding: 10px; background: #1b4332; color: white; text-align: left;'>Type</th><th style='padding: 10px; background: #1b4332; color: white; text-align: left;'>Total</th><th style='padding: 10px; background: #1b4332; color: white; text-align: left;'>Date</th><th style='padding: 10px; background: #1b4332; color: white; text-align: left;'>Status</th></tr>";
        
        while($row = $result->fetch_assoc()) {
            $status = isset($row['status']) ? $row['status'] : 'Pending';
            
            echo "<tr>";
            echo "<td style='padding: 10px; border-bottom: 1px solid #ddd;'><strong>#" . $row['id'] . "</strong></td>";
            echo "<td style='padding: 10px; border-bottom: 1px solid #ddd;'>" . $row['order_type'] . "</td>";
            echo "<td style='padding: 10px; border-bottom: 1px solid #ddd;'><strong>₱" . number_format($row['total_amount'], 2) . "</strong></td>";
            echo "<td style='padding: 10px; border-bottom: 1px solid #ddd;'>" . date('M d, Y', strtotime($row['order_date'])) . "</td>";
            
            echo "<td style='padding: 10px; border-bottom: 1px solid #ddd;'>";
            if ($status == 'Pending') {
                echo "<span style='background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;'> Pending</span>";
            } elseif ($status == 'Delivered') {
                echo "<span style='background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;'> Delivered</span>";
            } else {
                echo "<span style='background: #eef7f4; color: #1b4332; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;'> " . $status . "</span>";
            }
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<div style='text-align: center; padding: 30px; color: #666;'>This customer hasn't placed any orders yet.</div>";
    }

    $stmt->close();
    $conn->close();
}
?>