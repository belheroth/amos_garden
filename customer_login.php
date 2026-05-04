<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $raw_password = $_POST['password'];

    // Find the user by their email
    $stmt = $conn->prepare("SELECT id, full_name, password FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // SECURITY: Verify the typed password against the scrambled database password!
        if (password_verify($raw_password, $user['password'])) {
            // Password is correct! Give them the Customer Badge
            $_SESSION['customer_logged_in'] = true;
            $_SESSION['customer_id'] = $user['id'];
            $_SESSION['customer_name'] = $user['full_name'];
            
            // Send them back to the homepage
            header("Location: index.php");
            exit();
        } else {
            $error_msg = "Incorrect password. Please try again.";
        }
    } else {
        $error_msg = "No account found with that email address.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Login - Amos Garden</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-container { max-width: 400px; margin: 60px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b4332; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 16px; }
        .error-msg { color: #721c24; background-color: #f8d7da; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; font-weight: bold; }
    </style>
</head>
<body style="background-color: #f8fbf9;">

    <nav class="navbar">
        <div class="logo">🌿 Amos Garden</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Cart</a></li>
        </ul>
    </nav>

    <div class="auth-container">
        <h2 style="color: #1b4332; margin-bottom: 20px; text-align: center;">Welcome Back</h2>
        
        <?php if (!empty($error_msg)): ?>
            <div class="error-msg"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <form method="POST" action="customer_login.php">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="juan@example.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%;">Log In</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            Don't have an account? <a href="register.php" style="color: #52b788; font-weight: bold;">Sign Up Here</a>
        </p>
    </div>

</body>
</html>
<?php $conn->close(); ?>