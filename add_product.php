<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];
    
    // --- NEW IMAGE UPLOAD LOGIC ---
    $image_path = ""; 
    
    // Check if an image file was actually uploaded without errors
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $target_dir = "uploads/"; // The folder we just created
        $file_name = basename($_FILES["image_file"]["name"]);
        $target_file = $target_dir . $file_name;
        
        // Move the file from its temporary location to our uploads folder
        if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
            $image_path = $target_file; // Save this path to the database
        } else {
            $success_msg = "Error: Failed to upload the image.";
        }
    }

    // Only insert into database if we don't have an upload error
    if (empty($success_msg) || strpos($success_msg, 'Success') !== false || $image_path !== "") {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock_quantity, image_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $name, $description, $price, $stock, $image_path);
        
        if ($stmt->execute()) {
            $success_msg = "🌱 Success! " . $name . " has been added with its image.";
        } else {
            $success_msg = "Database Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Amos Garden Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-form-container { padding: 50px 80px; max-width: 600px; margin: 0 auto; background: white; margin-top: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b4332; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 16px; }
        .success-banner { background-color: #eef7f4; color: #1b4332; padding: 15px; border-left: 5px solid #52b788; margin-bottom: 20px; font-weight: bold; }
    </style>
</head>
<body style="background-color: #f4f7f6;">
    
    <nav class="navbar" style="border-bottom: 3px solid #1b4332;">
        <div class="logo" style="color: #1b4332;">🔒 Amos Garden Admin</div>
        <ul class="nav-links">
            <li><a href="inventory.php">🔙 Back to Inventory</a></li>
            <li><a href="index.php">View Public Shop</a></li>
        </ul>
    </nav>

    <div class="admin-form-container">
        <h2 style="color: #1b4332; margin-bottom: 20px;">Add a New Plant</h2>
        
        <?php if (!empty($success_msg)): ?>
            <div class="success-banner"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <form method="POST" action="add_product.php" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Plant Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label for="price">Price (₱)</label>
                <input type="number" id="price" name="price" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="stock_quantity">Stock Quantity</label>
                <input type="number" id="stock_quantity" name="stock_quantity" required>
            </div>

            <div class="form-group">
                <label for="image_file">Upload Plant Picture</label>
                <input type="file" id="image_file" name="image_file" accept="image/png, image/jpeg, image/webp" required style="border:none; padding-left:0;">
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%; background-color: #1b4332;">Upload and Save Plant</button>
        </form>
    </div>

</body>
</html>
<?php $conn->close(); ?>