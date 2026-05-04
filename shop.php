<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

$active_category = isset($_GET['category']) ? $_GET['category'] : 'All';
$cat_sql = "SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != ''";
$categories = $conn->query($cat_sql);

if ($active_category == 'All') {
    $product_sql = "SELECT * FROM products ORDER BY id DESC";
    $products = $conn->query($product_sql);
} else {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY id DESC");
    $stmt->bind_param("s", $active_category);
    $stmt->execute();
    $products = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop - Amos Garden</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .shop-header { text-align: center; padding: 40px 80px 20px; background-color: #eef7f4; }
        .shop-header h1 { color: #1b4332; font-size: 36px; margin-bottom: 10px; }
        .category-menu { display: flex; justify-content: center; gap: 15px; margin: 30px 0; flex-wrap: wrap; }
        .cat-btn { padding: 10px 20px; border-radius: 30px; text-decoration: none; font-weight: bold; font-size: 14px; border: 2px solid #52b788; transition: 0.3s; }
        .cat-btn.active { background-color: #52b788; color: white; }
        .cat-btn:not(.active) { background-color: white; color: #52b788; }
        .cat-btn:not(.active):hover { background-color: #eef7f4; }
        .products { padding: 20px 80px 60px; }
        .product-grid { display: flex; gap: 25px; flex-wrap: wrap; justify-content: flex-start; }
        
        /* --- NEW POPUP (MODAL) STYLING --- */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999; }
        .cart-modal { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); z-index: 1000; text-align: center; min-width: 300px; }
        .cart-modal h3 { color: #1b4332; margin-bottom: 20px; }
        .modal-buttons { display: flex; justify-content: center; gap: 10px; }
    </style>
</head>
<body style="background-color: #f8fbf9;">

    <nav class="navbar">
        <div class="logo"> Amos Garden</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php" class="active">Shop</a></li>
            <li><a href="plant_doctor.php" style="color: #52b788; font-weight: bold;"> Plant Doctor</a></li>
            <li><a href="cart.php">Cart</a></li>
            <?php if (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true): ?>
               <li><a href="my_account.php" style="color: #1b4332; font-weight: bold;">Hi, <?php echo $_SESSION['customer_name']; ?>!</a></li>
                <li><a href="customer_logout.php" style="color: #e63946; font-size: 14px;">Logout</a></li>
            <?php else: ?>
                <li><a href="register.php" style="color: #52b788; font-weight: bold;">Sign Up / Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
<button onclick="window.history.back();" class="btn-back">← Go Back</button>
    <header class="shop-header">
        <h1>Our Plant Collection</h1>
        <p>Find the perfect green companion for your space.</p>
        <div class="category-menu">
            <a href="shop.php" class="cat-btn <?php echo ($active_category == 'All') ? 'active' : ''; ?>">All Plants</a>
            <?php
            if ($categories->num_rows > 0) {
                while($cat = $categories->fetch_assoc()) {
                    $cat_name = $cat['category'];
                    $is_active = ($active_category == $cat_name) ? 'active' : '';
                    echo "<a href='shop.php?category=" . urlencode($cat_name) . "' class='cat-btn " . $is_active . "'>" . $cat_name . "</a>";
                }
            }
            ?>
        </div>
    </header>

    <section class="products">
        <div class="product-grid">
            <?php
            if ($products->num_rows > 0) {
                while($row = $products->fetch_assoc()) {
                    echo '<div class="card">';
                    $img_src = !empty($row["image_url"]) ? $row["image_url"] : "https://via.placeholder.com/200x200/f4f7f6/333?text=" . urlencode($row["name"]);
                    echo '<img src="' . $img_src . '" alt="' . $row["name"] . '" style="height:200px; width:100%; object-fit:cover;">';
                    echo '<h3>' . $row["name"] . '</h3>';
                    echo '<p style="color: #666; font-size: 14px; margin-bottom: 10px;">' . $row["category"] . '</p>';
                    echo '<p style="font-size: 18px; font-weight: bold; color: #1b4332;">₱' . number_format($row["price"], 2) . '</p>';
                    
                    // --- CHANGED: This is now a button that triggers JavaScript instead of a link ---
                    // We use addslashes() just in case a plant name has an apostrophe in it (like "Amos's Fern")
                    echo '<button onclick="addToCart(' . $row["id"] . ', \'' . addslashes($row["name"]) . '\')" class="btn-outline" style="width:100%;">Add to Cart</button>';
                    
                    echo '</div>';
                }
            } else {
                echo "<p style='width:100%; text-align:center; padding: 40px;'>No plants found in this category.</p>";
            }
            ?>
        </div>
    </section>

    <div class="modal-overlay" id="modalOverlay" onclick="closeModal()"></div>
    <div class="cart-modal" id="cartModal">
        <h3 id="modalText">Plant added to cart!</h3>
        <div class="modal-buttons">
            <button onclick="closeModal()" class="btn-outline" style="padding: 10px 20px; border-color: #ccc; color: #555;">Keep Shopping</button>
            <a href="cart.php" class="btn-primary" style="text-decoration:none; padding: 10px 20px;">View Cart</a>
        </div>
    </div>

    <script>
        function addToCart(plantId, plantName) {
            // 1. Send the data to our background worker
            fetch('add_to_cart_ajax.php?id=' + plantId)
            .then(response => response.text())
            .then(data => {
                // 2. Change the text in the popup to show the exact plant they clicked
                document.getElementById('modalText').innerText =  plantName + " was added to your cart!";
                
                // 3. Make the popup and the dark background visible
                document.getElementById('cartModal').style.display = 'block';
                document.getElementById('modalOverlay').style.display = 'block';
            });
        }

        function closeModal() {
            // Hide the popup and the dark background
            document.getElementById('cartModal').style.display = 'none';
            document.getElementById('modalOverlay').style.display = 'none';
        }
    </script>

</body>
</html>
<?php $conn->close(); ?>