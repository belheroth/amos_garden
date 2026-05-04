<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

$success_msg = "";
$product_id = isset($_GET['id']) ? $_GET['id'] : 0;

// 1. If form is submitted, update the database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];
    
    // Check if they uploaded a NEW image
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image_file"]["name"]);
        
        move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file);
        
        // Update everything including the new image
        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock_quantity=?, image_url=? WHERE id=?");
        $stmt->bind_param("ssdisi", $name, $description, $price, $stock, $target_file, $id);
    } else {
        // Update everything EXCEPT the image (keep the old one)
        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock_quantity=? WHERE id=?");
        $stmt->bind_param("ssdii", $name, $description, $price, $stock, $id);
    }
    
    if ($stmt->execute()) {
        $success_msg = "✅ Plant updated successfully!";
    } else {
        $success_msg = "Error updating plant: " . $conn->error;
    }
    $product_id = $id; // Keep the ID for fetching updated data below
}

// 2. Fetch the current data to put inside the form fields
$sql = "SELECT * FROM products WHERE id = " . $product_id;
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    die("Product not found.");
}
$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - Amos Garden Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-form-container { padding: 40px; max-width: 600px; margin: 40px auto; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b4332; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 16px; }
        .success-banner { background-color: #eef7f4; color: #1b4332; padding: 15px; border-left: 5px solid #52b788; margin-bottom: 20px; font-weight: bold; }
        .current-img { margin-bottom: 10px; border-radius: 8px; }
    </style>
</head>
<body style="background-color: #f4f7f6;">
    
    <nav class="navbar" style="border-bottom: 3px solid #1b4332;">
        <div class="logo" style="color: #1b4332;">🔒 Amos Garden Admin</div>
        <ul class="nav-links">
            <li><a href="inventory.php">🔙 Back to Inventory</a></li>
        </ul>
    </nav>

    <div class="admin-form-container">
        <h2 style="color: #1b4332; margin-bottom: 20px;">Edit Plant Details</h2>
        
        <?php if (!empty($success_msg)): ?>
            <div class="success-banner"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <form method="POST" action="edit_product.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

            <div class="form-group">
                <label>Plant Name</label>
                <input type="text" name="name" required value="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3" required><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Price (₱)</label>
                <input type="number" name="price" step="0.01" required value="<?php echo $product['price']; ?>">
            </div>

            <div class="form-group">
                <label>Stock Quantity</label>
                <input type="number" name="stock_quantity" required value="<?php echo $product['stock_quantity']; ?>">
            </div>

            <div class="form-group">
                <label>Current Image</label><br>
                <img src="<?php echo $product['image_url']; ?>" width="100" class="current-img"><br>
                <label style="margin-top:10px;">Upload a New Picture (Optional - leave blank to keep current)</label>
                <input type="file" name="image_file" accept="image/png, image/jpeg, image/webp" style="border:none; padding-left:0;">
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%; background-color: #fca311; color: #fff;">Save Changes</button>
        </form>
    </div>

</body>
</html>
<?php $conn->close(); ?>