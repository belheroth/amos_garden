<?php
session_start();
session_destroy(); // This shreds the "Admin Badge"
header("Location: login.php"); // Send them back to the login screen
exit();
?>