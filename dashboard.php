<?php
include 'auth.php';
include 'picker.php';
require_login('Disaster Victim');
$me = current_user($conn);

$shelters = db_query($conn, "SELECT shelter_id, shelter_name, shelter_address FROM shelter ORDER BY shelter_name LIMIT 4");
$orders = db_query($conn,
    "SELECT o.order_id, o.order_status, s.shelter_name FROM order_request o
     JOIN shelter s ON s.shelter_id = o.shelter_id WHERE o.user_id = ?
     ORDER BY o.order_date DESC, o.order_id DESC LIMIT 4", "i", [$_SESSION['user_id']]);
$map = inventory_map($conn);
$all_shelters = db_query($conn, "SELECT shelter_id, shelter_name FROM shelter ORDER BY shelter_name");

page_start("Dashboard", "dashboard.php");
?>
<section class="panel">
    <h2>Relief Shelters</h2>
    <?php foreach ($shelters as $s): ?>
    <div class="row-box">
        <div><b><?php echo h($s['shelter_name']); ?></b><span><?php echo h($s['shelter_address']); ?></span></div>
        <a class="pill small" href="shelter.php?id=<?php echo (int)$s['shelter_id']; ?>">View Shelter</a>
    </div>
    <?php endforeach; ?>
    <div class="center"><a class="pill" href="shelters.php">View All Shelters</a></div>
</section>

<div class="cols">
    <section class="panel">
        <h2>Request Aid</h2>
        <form action="place_order.php" method="POST">
            <label for="shelter_id">Shelter:</label>
            <select id="shelter_id" name="shelter_id" required>
                <option value="">Select a shelter</option>
                <?php foreach ($all_shelters as $s): ?><option value="<?php echo (int)$s['shelter_id']; ?>"><?php echo h($s['shelter_name']); ?></option><?php endforeach; ?>
            </select>
            <label for="item_id">Item:</label>
            <select id="item_id" name="item_id" required><option value="">Select an item</option></select>
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" min="1" placeholder="Enter quantity" required>
            <label for="order_address">Shipping Address:</label>
            <input type="text" id="order_address" name="order_address" placeholder="Street, City, State, ZIP" value="<?php echo h($me['user_address']); ?>" required>
            <div class="center"><button class="pill" type="submit">Submit</button></div>
        </form>
    </section>
    <section class="panel">
        <h2>My Orders</h2>
        <?php if (count($orders) === 0): ?>
            <p class="empty">No orders yet.</p>
        <?php else: ?>
        <table class="grid">
            <tr><th>Order #</th><th>Item</th><th>Qty</th><th>Shelter</th><th>Order Status</th></tr>
            <?php foreach ($orders as $o): $lines = order_lines($conn, $o['order_id']); $qty = 0; foreach ($lines as $l) $qty += $l['quantity']; ?>
            <tr>
                <td><?php echo order_no($o['order_id']); ?></td>
                <td><?php echo h($lines[0]['item_name'] ?? "-") . (count($lines) > 1 ? " +" . (count($lines) - 1) . " more" : ""); ?></td>
                <td><?php echo $qty; ?></td>
                <td><?php echo h($o['shelter_name']); ?></td>
                <td class="status <?php echo h($o['order_status']); ?>"><?php echo h($o['order_status']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
        <div class="center"><a class="pill small" href="my_orders.php">View All Orders</a></div>
    </section>
</div>
<?php page_end(); render_picker_js($map); ?>
