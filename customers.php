<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

$sql = "SELECT * FROM customers ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registered Customers - Amos Garden Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { padding: 50px 80px; }
        table.main-table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .main-table th, .main-table td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        .main-table th { background-color: #1b4332; color: white; }
        
        .btn-action { background-color: #228be6; color: white; padding: 6px 12px; border-radius: 4px; border: none; cursor: pointer; font-size: 13px; font-weight: bold; }
        .btn-action:hover { opacity: 0.8; }

        /* --- NEW POPUP (MODAL) STYLING --- */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 999; }
        .history-modal { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); z-index: 1000; width: 90%; max-width: 800px; max-height: 80vh; overflow-y: auto; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eef7f4; padding-bottom: 15px; margin-bottom: 15px; }
        .close-btn { background: none; border: none; font-size: 24px; cursor: pointer; color: #888; }
        .close-btn:hover { color: #e63946; }
    </style>
</head>
<body style="background-color: #f4f7f6;">
    
    <nav class="navbar" style="border-bottom: 3px solid #1b4332;">
        <div class="logo" style="color: #1b4332;"> Amos Garden Admin</div>
        <ul class="nav-links">
            <li><a href="admin.php"> Orders</a></li>
            <li><a href="inventory.php"> Inventory</a></li>
            <li><a href="customers.php" class="active" style="color:#1b4332; font-weight:bold;"> Customers</a></li>
            <li><a href="index.php">View Public Shop</a></li>
            <li><a href="logout.php" style="color: #e63946;"> Logout</a></li>
        </ul>
    </nav>

    <div class="admin-container">
        <h2 style="color: #1b4332;">Registered User Accounts</h2>
        <p style="margin-bottom: 20px;">View all customers who have created an account on Amos Garden.</p>
        
        <?php
        if ($result->num_rows > 0) {
            echo "<table class='main-table'>";
            echo "<tr><th>Account ID</th><th>Full Name</th><th>Email Address</th><th>Date Joined</th><th>Action</th></tr>";
            
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td><strong>#" . $row['id'] . "</strong></td>";
                echo "<td>" . $row['full_name'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . date('M d, Y', strtotime($row['created_at'])) . "</td>";
                
                // Changed from <a> link to a <button> that triggers JS
                echo "<td><button onclick=\"openHistoryModal('" . htmlspecialchars($row['email']) . "', '" . addslashes($row['full_name']) . "')\" class='btn-action'> View History</button></td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='background: white; padding: 20px; border-radius: 8px;'>No customers have registered yet.</p>";
        }
        ?>
    </div>

    <div class="modal-overlay" id="modalOverlay" onclick="closeModal()"></div>
    <div class="history-modal" id="historyModal">
        <div class="modal-header">
            <div>
                <h2 id="modalCustomerName" style="color: #1b4332; margin: 0;">Purchase History</h2>
                <p id="modalCustomerEmail" style="margin: 5px 0 0 0; color: #666; font-size: 14px;"></p>
            </div>
            <button class="close-btn" onclick="closeModal()">✖</button>
        </div>
        
        <div id="modalContent">
            <p style="text-align: center; color: #888;">Loading history...</p>
        </div>
    </div>

    <script>
        function openHistoryModal(email, name) {
            // Set the customer name and email at the top of the popup
            document.getElementById('modalCustomerName').innerText = "History: " + name;
            document.getElementById('modalCustomerEmail').innerText = email;
            
            // Show the loading text
            document.getElementById('modalContent').innerHTML = '<p style="text-align: center; color: #888;">Loading history...</p>';

            // Open the popup
            document.getElementById('modalOverlay').style.display = 'block';
            document.getElementById('historyModal').style.display = 'block';

            // Fetch the table from the background worker
            fetch('get_customer_history_ajax.php?email=' + encodeURIComponent(email))
                .then(response => response.text())
                .then(data => {
                    // Inject the table into the popup
                    document.getElementById('modalContent').innerHTML = data;
                });
        }

        function closeModal() {
            document.getElementById('modalOverlay').style.display = 'none';
            document.getElementById('historyModal').style.display = 'none';
        }
    </script>

</body>
</html>
<?php $conn->close(); ?>