<?php
// approve/deny one pending order, or all pending orders at the worker's current shelter
include 'auth.php';
require_login('Relief Worker');
$to = $_POST['return'] ?? "worker_dashboard.php";
$to = in_array($to, ["worker_dashboard.php", "aid_requests.php"], true) ? $to : "worker_dashboard.php";
if ($_SERVER["REQUEST_METHOD"] != "POST") redirect($to);

$shelter = current_shelter($conn);
if (!$shelter) { flash("You have no shelter assigned."); redirect($to); }
$action = $_POST['action'] ?? "";

if ($action === "approve" || $action === "deny") {
    [$ok, $msg] = decide_order($conn, (int)$_POST['order_id'], $action, (int)$shelter['shelter_id']);
    flash($msg);
} elseif ($action === "approve_all" || $action === "deny_all") {
    $verb = $action === "approve_all" ? "approve" : "deny";
    $done = 0; $skipped = [];
    foreach (pending_orders($conn, $shelter['shelter_id']) as $o) {
        [$ok, $msg] = decide_order($conn, (int)$o['order_id'], $verb, (int)$shelter['shelter_id']);
        if ($ok) $done++; else $skipped[] = $msg;
    }
    flash(($verb === "approve" ? "Approved " : "Denied ") . $done . " order(s).");
    foreach ($skipped as $m) flash($m);
}
redirect($to);
?>
