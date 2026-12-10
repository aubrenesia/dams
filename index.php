<?php
include 'auth.php';
redirect(isset($_SESSION['user_id']) ? home_for($_SESSION['role']) : "login.php");
?>
