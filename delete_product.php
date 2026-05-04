<?php
// Check if an ID was passed in the URL
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "amos_garden";
    $conn = new mysqli($servername, $username, $password, $database);

    // Delete the product from the database
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

// Immediately send the user back to the admin page after deleting
header("Location: admin.php");
exit();
?>