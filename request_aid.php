<?php
include 'auth.php';
include 'picker.php';
require_login('Disaster Victim');
$me = current_user($conn);
$cart = $_SESSION['cart'] ?? ["shelter_id" => 0, "items" => [], "address" => ""];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? "";
    if ($action === "add") {
        $sid = (int)$_POST['shelter_id']; $iid = (int)$_POST['item_id']; $qty = (int)$_POST['quantity'];
        $cart['address'] = trim($_POST['order_address'] ?? "");
        $r = db_query($conn, "SELECT item_name, item_count FROM inventory WHERE item_id = ? AND shelter_id = ?", "ii", [$iid, $sid]);
        if (count($r) === 0) {
            flash("Select a shelter and one of its items.");
        } elseif (count($cart['items']) > 0 && $cart['shelter_id'] !== $sid) {
            flash("Your order already has items from another shelter. Submit or clear it before choosing a different shelter.");
        } elseif ($qty < 1) {
            flash("Enter a quantity of at least 1.");
        } elseif (($cart['items'][$iid] ?? 0) + $qty > $r[0]['item_count']) {
            flash("Only " . $r[0]['item_count'] . " x " . $r[0]['item_name'] . " available.");
        } else {
            $cart['shelter_id'] = $sid;
            $cart['items'][$iid] = ($cart['items'][$iid] ?? 0) + $qty;
        }
    } elseif ($action === "remove") {
        unset($cart['items'][(int)$_POST['item_id']]);
    } elseif ($action === "clear") {
        $cart = ["shelter_id" => 0, "items" => [], "address" => $cart['address']];
    } elseif ($action === "submit") {
        $lines = [];
        foreach ($cart['items'] as $iid => $q) $lines[] = [$iid, $q];
        [$order_id, $err] = create_order($conn, $_SESSION['user_id'], (int)$cart['shelter_id'], $_POST['order_address'] ?? $cart['address'], $lines);
        if ($err) {
            flash($err);
        } else {
            unset($_SESSION['cart']);
            flash("Order #" . order_no($order_id) . " submitted. Status: Pending.");
            redirect("my_orders.php");
        }
        $cart['address'] = trim($_POST['order_address'] ?? "");
    }
    $_SESSION['cart'] = $cart;
    redirect("request_aid.php");
}

$map = inventory_map($conn);
$all_shelters = db_query($conn, "SELECT shelter_id, shelter_name FROM shelter ORDER BY shelter_name");
$pre = (int)($_GET['shelter_id'] ?? 0) ?: (int)$cart['shelter_id'];
$address = $cart['address'] !== "" ? $cart['address'] : ($me['user_address'] ?? "");
$cart_rows = [];
if (count($cart['items']) > 0) {
    foreach ($cart['items'] as $iid => $q) {
        $r = db_query($conn, "SELECT item_name FROM inventory WHERE item_id = ?", "i", [$iid]);
        $cart_rows[] = ["id" => $iid, "name" => $r[0]['item_name'] ?? "?", "qty" => $q];
    }
    $sh = db_query($conn, "SELECT shelter_name FROM shelter WHERE shelter_id = ?", "i", [$cart['shelter_id']]);
}

page_start("Request Aid", "request_aid.php");
?>
<div class="cols">
    <section class="panel">
        <h2>Request Aid</h2>
        <form action="request_aid.php" method="POST">
            <input type="hidden" name="action" value="add">
            <label for="shelter_id">Shelter:</label>
            <select id="shelter_id" name="shelter_id" required>
                <option value="">Select a shelter</option>
                <?php foreach ($all_shelters as $s): ?><option value="<?php echo (int)$s['shelter_id']; ?>" <?php echo $pre === (int)$s['shelter_id'] ? "selected" : ""; ?>><?php echo h($s['shelter_name']); ?></option><?php endforeach; ?>
            </select>
            <label for="item_id">Item:</label>
            <select id="item_id" name="item_id" required><option value="">Select an item</option></select>
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" min="1" placeholder="Enter quantity" required>
            <label for="order_address">Shipping Address:</label>
            <input type="text" id="order_address" name="order_address" placeholder="Street, City, State, ZIP" value="<?php echo h($address); ?>" required>
            <div class="center"><button class="pill" type="submit">Add to Order</button></div>
        </form>
    </section>
    <section class="panel">
        <h2>My Order</h2>
        <?php if (count($cart_rows) === 0): ?>
            <p class="empty">Your order is empty. Pick a shelter and add the items you need.</p>
        <?php else: ?>
        <p class="note">Shelter: <b><?php echo h($sh[0]['shelter_name'] ?? ""); ?></b></p>
        <table class="grid"><tr><th>Item</th><th>Qty</th><th></th></tr>
            <?php foreach ($cart_rows as $c): ?>
            <tr><td><?php echo h($c['name']); ?></td><td><?php echo (int)$c['qty']; ?></td>
                <td><form method="POST" action="request_aid.php" class="inline">
                    <input type="hidden" name="action" value="remove"><input type="hidden" name="item_id" value="<?php echo (int)$c['id']; ?>">
                    <button class="pill small ghost">Remove</button></form></td></tr>
            <?php endforeach; ?>
        </table>
        <form method="POST" action="request_aid.php" class="center">
            <input type="hidden" name="order_address" value="<?php echo h($address); ?>">
            <button class="pill" name="action" value="submit">Submit Order</button>
            <button class="pill ghost" name="action" value="clear" formnovalidate>Clear</button>
        </form>
        <?php endif; ?>
    </section>
</div>
<?php page_end(); render_picker_js($map); ?>
