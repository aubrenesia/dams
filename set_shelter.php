<?php
include 'auth.php';
require_login('Relief Worker');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach (managed_shelters($conn) as $s) {
        if ((int)$s['shelter_id'] === (int)($_POST['shelter_id'] ?? 0)) $_SESSION['shelter_id'] = (int)$s['shelter_id'];
    }
}
$to = $_POST['return'] ?? "worker_dashboard.php";
redirect(in_array($to, ["worker_dashboard.php", "aid_requests.php", "inventory.php", "order_history.php"], true) ? $to : "worker_dashboard.php");
?>
