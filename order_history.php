<?php
include 'auth.php';
require_login('Relief Worker');
$shelter = current_shelter($conn);

page_start("Order History", "order_history.php", $conn);
if (!$shelter) { echo '<p class="empty">You have no shelter assigned yet.</p>'; page_end(); exit; }
$q = trim($_GET['q'] ?? "");
$like = "%" . $q . "%";
$orders = db_query($conn,
    "SELECT o.order_id, o.order_date, o.order_status, u.first_name, u.last_name
     FROM order_request o JOIN user u ON u.user_id = o.user_id
     WHERE o.shelter_id = ? AND (CAST(o.order_id AS CHAR) LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR o.order_status LIKE ?
        OR EXISTS (SELECT 1 FROM order_item oi JOIN inventory i ON i.item_id = oi.item_id
                   WHERE oi.order_id = o.order_id AND i.item_name LIKE ?))
     ORDER BY o.order_date DESC, o.order_id DESC", "isssss", [$shelter['shelter_id'], $like, $like, $like, $like, $like]);
?>
<form class="searchbar" method="GET" action="order_history.php">
    <input type="search" name="q" value="<?php echo h($q); ?>" placeholder="Search orders">
</form>
<div class="cards">
<?php foreach ($orders as $o): ?>
    <section class="card">
        <h3>Order #<?php echo order_no($o['order_id']); ?></h3>
        <div class="meta"><span class="status <?php echo h($o['order_status']); ?>"><?php echo h($o['order_status']); ?></span>
            &middot; <?php echo h($o['last_name'] . ", " . substr($o['first_name'], 0, 1) . "."); ?> &middot; <?php echo fmt_date($o['order_date']); ?></div>
        <table class="grid"><tr><th>Item</th><th>Qty</th></tr>
            <?php foreach (order_lines($conn, $o['order_id']) as $l): ?>
            <tr><td><?php echo h($l['item_name']); ?></td><td><?php echo (int)$l['quantity']; ?></td></tr>
            <?php endforeach; ?>
        </table>
    </section>
<?php endforeach; ?>
</div>
<?php if (count($orders) === 0): ?><p class="empty"><?php echo $q === "" ? "No orders at this shelter yet." : "No orders match your search."; ?></p><?php endif; ?>
<?php page_end(); ?>
