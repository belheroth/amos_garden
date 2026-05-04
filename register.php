<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "amos_garden";
$conn = new mysqli($servername, $username, $password, $database);

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $raw_password = $_POST['password'];

    // SECURITY: Hash the password! 
    // This turns "plants123" into something like "$2y$10$w8...gibberish..."
    $hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);

    // Check if the email is already registered
    $check_email = $conn->prepare("SELECT id FROM customers WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $result = $check_email->get_result();

    if ($result->num_rows > 0) {
        $msg = "<div class='error-msg'>This email is already registered. Please log in.</div>";
    } else {
        // Insert the new customer
        $stmt = $conn->prepare("INSERT INTO customers (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        
        if ($stmt->execute()) {
            $msg = "<div class='success-msg'>Account created successfully! You can now log in.</div>";
        } else {
            $msg = "<div class='error-msg'>Error creating account: " . $stmt->error . "</div>";
        }
        $stmt->close();
    }
    $check_email->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Amos Garden</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-container { max-width: 400px; margin: 60px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b4332; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 16px; }
        .success-msg { color: #155724; background-color: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; font-weight: bold; }
        .error-msg { color: #721c24; background-color: #f8d7da; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; font-weight: bold; }
    </style>
</head>
<body style="background-color: #f8fbf9;">

    <nav class="navbar">
        <div class="logo"> Amos Garden</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Cart</a></li>
        </ul>
    </nav>

    <div class="auth-container">
        <h2 style="color: #1b4332; margin-bottom: 20px; text-align: center;">Create an Account</h2>
        
        <?php echo $msg; ?>

        <form method="POST" action="register.php">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required placeholder="Juan Dela Cruz">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="juan@example.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Choose a strong password">
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%;">Sign Up</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            Already have an account? <a href="customer_login.php" style="color: #52b788; font-weight: bold;">Log In Here</a>
        </p>
    </div>

</body>
</html>
<?php $conn->close(); ?>