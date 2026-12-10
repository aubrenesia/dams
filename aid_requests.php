<?php
include 'auth.php';
require_login('Relief Worker');
$shelter = current_shelter($conn);

page_start("Aid Requests", "aid_requests.php", $conn);
if (!$shelter) { echo '<p class="empty">You have no shelter assigned yet.</p>'; page_end(); exit; }
$orders = pending_orders($conn, $shelter['shelter_id']);
?>
<section class="panel">
    <h2>Incoming Orders</h2>
    <p class="note" style="text-align:center"><?php echo h($shelter['shelter_name']); ?> &middot; <?php echo count($orders); ?> pending</p>
    <?php if (count($orders) > 0): ?>
    <form method="POST" action="decide.php" class="bar">
        <input type="hidden" name="return" value="aid_requests.php">
        <button class="pill ok" name="action" value="approve_all" onclick="return confirm('Approve every pending order? Orders without enough stock are skipped.')">Approve All</button>
        <button class="pill no" name="action" value="deny_all" onclick="return confirm('Deny every pending order?')">Deny All</button>
    </form>
    <?php endif; ?>
    <?php render_incoming($orders, true, "aid_requests.php"); ?>
</section>
<?php page_end(); ?>
