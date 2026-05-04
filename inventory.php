<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory - Amos Garden Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { padding: 50px 80px; }
        .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #1b4332; color: white; }
        .action-btns a { padding: 8px 12px; border-radius: 4px; text-decoration: none; color: white; font-size: 14px; font-weight: bold; margin-right: 5px; }
        .btn-edit { background-color: #fca311; } /* Orange for edit */
        .btn-delete { background-color: #e63946; } /* Red for delete */
    </style>
</head>
<body style="background-color: #f4f7f6;">
    
    <nav class="navbar" style="border-bottom: 3px solid #1b4332;">
        <div class="logo" style="color: #1b4332;">🔒 Amos Garden Admin</div>
        <ul class="nav-links">
            <li><a href="admin.php">📦 Orders</a></li>
            <li><a href="inventory.php" class="active" style="color:#1b4332; font-weight:bold;">🪴 Inventory</a></li>
            <li><a href="index.php">View Public Shop</a></li>
        </ul>
    </nav>

    <div class="admin-container">
        <div class="header-actions">
            <div>
                <h2 style="color: #1b4332;">Current Plant Inventory</h2>
                <p>Manage the plants available in your shop.</p>
            </div>
            <a href="add_product.php" class="btn-primary" style="text-decoration:none; background-color:#1b4332;">➕ Add New Plant</a>
        </div>
        
        <?php
        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>Image</th><th>Plant Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr>";
            
            while($product = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td><img src='" . $product['image_url'] . "' width='60' height='60' style='border-radius:4px; object-fit:cover;'></td>";
                echo "<td><strong>" . $product['name'] . "</strong></td>";
                echo "<td>₱" . number_format($product['price'], 2) . "</td>";
                echo "<td>" . $product['stock_quantity'] . "</td>";
                
                // Edit and Delete buttons side by side
                echo "<td class='action-btns'>";
                echo "<a href='edit_product.php?id=" . $product['id'] . "' class='btn-edit'>✏️ Edit</a>";
                echo "<a href='delete_product.php?id=" . $product['id'] . "' class='btn-delete' onclick='return confirm(\"Delete this plant entirely?\");'>🗑️ Delete</a>";
                echo "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='background: white; padding: 20px; border-radius: 8px;'>No plants in inventory.</p>";
        }
        ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>