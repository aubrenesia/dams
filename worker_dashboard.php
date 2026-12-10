<?php
include 'auth.php';
require_login('Relief Worker');
$shelter = current_shelter($conn);

page_start("Dashboard", "worker_dashboard.php", $conn);
if (!$shelter) { echo '<p class="empty">You have no shelter assigned yet. Ask an administrator to assign one.</p>'; page_end(); exit; }

$counts = ["Pending" => 0, "Approved" => 0, "Denied" => 0];
foreach (db_query($conn, "SELECT order_status, COUNT(*) AS n FROM order_request WHERE shelter_id = ? GROUP BY order_status",
                  "i", [$shelter['shelter_id']]) as $r) $counts[$r['order_status']] = (int)$r['n'];
?>
<div class="stats">
    <div class="stat"><div class="n"><?php echo $counts['Pending']; ?></div><div class="l">Pending Orders</div></div>
    <div class="stat"><div class="n"><?php echo $counts['Approved']; ?></div><div class="l">Approved Orders</div></div>
    <div class="stat"><div class="n"><?php echo $counts['Denied']; ?></div><div class="l">Denied Orders</div></div>
    <div class="stat"><div class="n"><?php echo $counts['Approved']; ?></div><div class="l">Orders To Be Shipped</div></div>
</div>
<section class="panel">
    <h2>Incoming Orders</h2>
    <p class="note" style="text-align:center"><?php echo h($shelter['shelter_name']); ?> &middot; <?php echo h($shelter['shelter_address']); ?></p>
    <?php render_incoming(pending_orders($conn, $shelter['shelter_id']), false, "worker_dashboard.php"); ?>
    <div class="center"><a class="pill small" href="aid_requests.php">View All Aid Requests</a></div>
</section>
<?php page_end(); ?>
