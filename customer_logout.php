<?php
session_start();

// We only remove the customer badge, so if they have plants in their cart, it doesn't delete their cart!
unset($_SESSION['customer_logged_in']);
unset($_SESSION['customer_id']);
unset($_SESSION['customer_name']);

// Send them back to the homepage
header("Location: index.php");
exit();
?>