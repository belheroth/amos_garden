
<?php
session_start();
// 1. CONNECT TO THE DATABASE
// XAMPP uses 'root' as the default username and a blank password
$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

// 2. FETCH THE PRODUCTS
$sql = "SELECT * FROM products";
$result = $conn->query($sql);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amos Garden</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

 <nav class="navbar">
    
        <div class="logo"> Amos Garden</div>
        
        <ul class="nav-links">
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="shop.php" class="active">Shop</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="plant_doctor.php" style="color: #52b788; font-weight: bold;"> Plant Doctor</a></li>
            <li><a href="landscaping.php">Landscaping</a></li>
            
            
            <?php if (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true): ?>
               <li><a href="my_account.php" style="color: #1b4332; font-weight: bold;">Hi, <?php echo $_SESSION['customer_name']; ?>!</a></li>
                <li><a href="customer_logout.php" style="color: #e63946; font-size: 14px;">Logout</a></li>
            <?php else: ?>
                <li><a href="register.php" style="color: #52b788; font-weight: bold;">Sign Up / Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <header class="hero">
        <div class="hero-text">
            <h1>Growing Beautiful Plants at Home</h1>
            <p>Bring life to your space in Parañaque City. We cultivate healthy, beautiful plants ready to thrive in your home.</p>
            <<a href="shop.php" class="btn-primary" style="text-decoration:none; display:inline-block;">Shop Now</a>
            
            <div class="stats">
                <div><strong>2000+</strong><br>Delivery</div>
                <div><strong>1200+</strong><br>Customers</div>
                <div><strong>1000+</strong><br>Products</div>
            </div>
        </div>
        <div class="hero-image">
            <img src="https://media.istockphoto.com/id/1380361370/photo/decorative-banana-plant-in-concrete-vase-isolated-on-white-background.jpg?s=612x612&w=0&k=20&c=eYADMQ9dXTz1mggdfn_exN2gY61aH4fJz1lfMomv6o4=" alt="Potted Plant">
        </div>
    </header>
<section class="ai-teaser">
        <div class="ai-teaser-image">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTErk4MsC-RCsEh9xzx_FNoDgWPTcu4uKGkaQ&s" alt="Scanning plant with phone">
        </div>
        <div class="ai-teaser-content">
            <h2 style="color: #1b4332;">Meet Your AI Plant Doctor   </h2>
            <p>Not sure why your favorite plant's leaves are turning yellow? Just snap a quick photo! Our real-time AI will scan your plant, diagnose the issue, and give you step-by-step care advice to bring it back to life.</p>
            <a href="plant_doctor.php" class="btn-primary" style="background-color: #fca311; color: white; text-decoration: none; display: inline-block; margin-top: 20px;">Try the AI Scanner for Free</a>
        </div>
    </section>
    <section class="products">
        <h2>Trending Now</h2>
        <div class="product-grid">
            
            <?php
            // 3. DISPLAY THE PRODUCTS
            // This loop checks if we have products, and if so, creates a card for each one
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="card">';
                    // We use placeholder images for now, but display the real database names and prices
                    echo '<img src="' . $row["image_url"] . '" alt="' . $row["name"] . '" style="height:200px; object-fit:cover;">';
                    echo '<h3>' . $row["name"] . '</h3>';
                    echo '<p>₱' . number_format($row["price"], 2) . '</p>';
                    echo '<a href="cart.php?action=add&id=' . $row["id"] . '" class="btn-outline" style="display:block; text-align:center; text-decoration:none;">Add to Cart</a>';
                    echo '</div>';
                }
            } else {
                echo "<p>No plants available right now. Check back soon!</p>";
            }
            // Close the database connection
            $conn->close();
            ?>

        </div>
    </section>
<section class="landscape-teaser">
        <div class="teaser-content">
            <h2>Professional Landscaping Services</h2>
            <p>Turn your backyard, balcony, or front lawn into a lush paradise. Our expert team designs and installs custom gardens right here in Parañaque City.</p>
            <a href="landscaping.php" class="btn-primary" style="text-decoration:none; display:inline-block; margin-top: 20px; background-color: #52b788;">View Our Portfolio</a>
        </div>
        <div class="teaser-images">
            <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=400&q=80" alt="Beautiful Garden">
            <img src="https://images.unsplash.com/photo-1558904541-efa843a96f09?auto=format&fit=crop&w=400&q=80" alt="Balcony Garden">
        </div>
    </section>

    
</body>
</html>