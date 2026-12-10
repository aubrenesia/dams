<?php
include 'auth.php';
require_login('Disaster Victim');
if ($_SERVER["REQUEST_METHOD"] != "POST") redirect("dashboard.php");

[$order_id, $err] = create_order($conn, $_SESSION['user_id'], (int)$_POST['shelter_id'], $_POST['order_address'] ?? "",
                                 [[(int)$_POST['item_id'], (int)$_POST['quantity']]]);
if ($err) {
    flash($err);
    redirect("dashboard.php");
}
flash("Order #" . order_no($order_id) . " submitted. Status: Pending.");
redirect("my_orders.php");
?>
