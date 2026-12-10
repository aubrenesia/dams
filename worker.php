<?php
include 'auth.php';
require_login('Relief Worker');

// orders at worker's shelter
$orders = db_query($conn,
    "SELECT o.order_id, o.order_date, o.order_status, o.order_address,
            s.shelter_name, u.first_name, u.last_name
     FROM order_request o
     JOIN shelter s ON s.shelter_id = o.shelter_id
     JOIN user u ON u.user_id = o.user_id
     WHERE s.user_id = ?
     ORDER BY o.order_status = 'Pending' DESC, o.order_date", "i", [$_SESSION['user_id']]);

$page_title = "Order Review";
include 'header.php';
?>
    <h1>Order Review</h1>
    <p class="muted">Orders placed at the shelters you manage. Approving an order reduces that shelter's stock.</p>
    <?php foreach ($orders as $o): ?>
    <div class="card">
        <b>Order #<?php echo (int)$o['order_id']; ?></b> &middot; <?php echo htmlspecialchars($o['shelter_name']); ?>
        &middot; <?php echo htmlspecialchars($o['first_name'] . " " . $o['last_name']); ?>
        <span class="status <?php echo htmlspecialchars($o['order_status']); ?>"><?php echo htmlspecialchars($o['order_status']); ?></span>
        <div class="muted"><?php echo htmlspecialchars($o['order_date']); ?> &middot; deliver to <?php echo htmlspecialchars($o['order_address']); ?></div>
        <ul>
        <?php foreach (order_lines($conn, $o['order_id']) as $l): ?>
            <li><?php echo (int)$l['quantity']; ?> x <?php echo htmlspecialchars($l['item_name']); ?></li>
        <?php endforeach; ?>
        </ul>
        <?php if ($o['order_status'] === 'Pending'): ?>
        <form class="inline" action="decide.php" method="POST">
            <input type="hidden" name="order_id" value="<?php echo (int)$o['order_id']; ?>">
            <button class="approve" name="action" value="approve">Approve</button>
            <button class="deny" name="action" value="deny">Deny</button>
        </form>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php if (count($orders) === 0): ?>
        <div class="card">No orders for your shelters yet.</div>
    <?php endif; ?>
<?php include 'footer.php'; ?>
