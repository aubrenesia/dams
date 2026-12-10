<?php
session_start();
$to = ($_GET['to'] ?? "") === "worker_login.php" ? "worker_login.php" : "login.php";
session_destroy();
header("Location: " . $to);
exit;
?>
