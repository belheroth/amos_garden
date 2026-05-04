<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

$msg = "";

// If the customer submits the landscaping request form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $details = $_POST['details'];

    $stmt = $conn->prepare("INSERT INTO landscaping_requests (name, phone, address, details) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $phone, $address, $details);
    
    if ($stmt->execute()) {
        $msg = "<div style='background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 30px; font-weight: bold;'>🌿 Thank you! Your landscaping request has been sent. Our team will contact you shortly to schedule a visit.</div>";
    } else {
        $msg = "<div style='background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 30px;'>Error submitting request. Please try again.</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Landscaping Services - Amos Garden</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .service-header { text-align: center; padding: 60px 80px; background: linear-gradient(to right, #eef7f4, #f8fbf9); }
        .service-header h1 { color: #1b4332; font-size: 42px; margin-bottom: 15px; }
        .service-header p { color: #555; font-size: 18px; max-width: 600px; margin: 0 auto; line-height: 1.6; }
        
        /* Portfolio Gallery */
        .portfolio-section { padding: 50px 80px; text-align: center; }
        .portfolio-section h2 { color: #1b4332; margin-bottom: 30px; font-size: 32px; }
        .gallery-grid { display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; }
        .gallery-item { width: 30%; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .gallery-item img { width: 100%; height: 250px; object-fit: cover; display: block; }
        .gallery-item h3 { padding: 15px; color: #2d6a4f; font-size: 18px; }

        /* Request Form */
        .request-section { padding: 50px 80px; background-color: #1b4332; color: white; display: flex; justify-content: center; }
        .form-container { background: white; color: #333; padding: 40px; border-radius: 12px; width: 100%; max-width: 600px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .form-container h2 { color: #1b4332; margin-bottom: 20px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b4332; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 16px; }
    </style>
</head>
<body style="background-color: #f8fbf9;">

    <nav class="navbar">
        <div class="logo"> Amos Garden</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php">Shop</a></li>
            <li><a href="landscaping.php" class="active" style="color: #52b788; font-weight: bold;">Landscaping</a></li>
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
    <header class="service-header">
        <h1>Transform Your Space</h1>
        <p>Beyond selling beautiful plants, Amos Garden offers professional landscaping services in Parañaque City. Let us turn your backyard, balcony, or front lawn into a lush, relaxing paradise.</p>
    </header>

    <section class="portfolio-section">
        <h2>Our Recent Projects</h2>
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80" alt="Modern Garden">
                <h3>Modern Zen Garden</h3>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1558904541-efa843a96f09?auto=format&fit=crop&w=600&q=80" alt="Balcony Oasis">
                <h3>Urban Balcony Oasis</h3>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1598902108854-10e335adac99?auto=format&fit=crop&w=600&q=80" alt="Front Yard Makeover">
                <h3>Front Yard Makeover</h3>
            </div>
        </div>
    </section>

    <section class="request-section">
        <div class="form-container">
            <h2>Request a Consultation</h2>
            <?php echo $msg; ?>
            <form method="POST" action="landscaping.php">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required placeholder="e.g., Maria Santos">
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" required placeholder="0917-123-4567">
                </div>
                <div class="form-group">
                    <label>Home Address (Parañaque City)</label>
                    <input type="text" name="address" required placeholder="Your full street address">
                </div>
                <div class="form-group">
                    <label>Tell us about your project</label>
                    <textarea name="details" rows="4" required placeholder="What are you looking for? (e.g., I want to add grass and tropical plants to my backyard)"></textarea>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; font-size: 18px;">Send Request</button>
            </form>
        </div>
    </section>

</body>
</html>
<?php $conn->close(); ?>