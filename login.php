<?php
session_start();

$error_msg = "";

// If the form is submitted, check the credentials
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "amos_garden";
    $conn = new mysqli($servername, $username, $password, $database);

    $input_user = $_POST['username'];
    $input_pass = $_POST['password'];

    // Search the database for this exact username and password match
    $stmt = $conn->prepare("SELECT id FROM admin_users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $input_user, $input_pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Match found! Give them the secret "Admin Badge" in their session
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php"); // Send them to the dashboard
        exit();
    } else {
        $error_msg = "Incorrect username or password.";
    }
    
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Amos Garden</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #1b4332; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-box { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); width: 100%; max-width: 400px; text-align: center; }
        .login-box h2 { color: #1b4332; margin-bottom: 20px; }
        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        .error { color: #e63946; background: #fde8e9; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>🌿 Amos Garden Admin</h2>
        
        <?php if (!empty($error_msg)): ?>
            <div class="error"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-primary" style="width: 100%; background-color: #1b4332;">Log In</button>
        </form>
        <br>
        <a href="index.php" style="color: #666; text-decoration: none; font-size: 14px;">← Back to Public Shop</a>
    </div>

</body>
</html> 