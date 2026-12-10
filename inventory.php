<?php
include 'auth.php';
require_login('Relief Worker');
$shelter = current_shelter($conn);

if ($shelter && $_SERVER["REQUEST_METHOD"] == "POST") {
    $sid = (int)$shelter['shelter_id'];
    if (($_POST['action'] ?? "") === "save") {
        $count = $_POST['new_count'] ?? "";
        if ($count === "" || !preg_match("/^\d+$/", $count)) {
            flash("Enter a whole number (0 or more) for the new count.");
        } else {
            $r = db_exec($conn, "UPDATE inventory SET item_count = ? WHERE item_id = ? AND shelter_id = ?",
                         "iii", [(int)$count, (int)$_POST['item_id'], $sid]);
            flash("Stock count saved.");
        }
    } elseif (($_POST['action'] ?? "") === "add") {
        $name = trim($_POST['item_name'] ?? ""); $qty = $_POST['quantity'] ?? "";
        if ($name === "" || $qty === "" || !preg_match("/^\d+$/", $qty)) {
            flash("Enter an item name and a whole-number quantity.");
        } elseif (count(db_query($conn, "SELECT item_id FROM inventory WHERE shelter_id = ? AND item_name = ?", "is", [$sid, $name])) > 0) {
            flash($name . " is already in this shelter's inventory. Use Update Count instead.");
        } else {
            db_exec($conn, "INSERT INTO inventory (item_name, item_count, shelter_id) VALUES (?, ?, ?)", "sii", [$name, (int)$qty, $sid]);
            flash($name . " added to inventory.");
        }
    }
    redirect("inventory.php" . (($_GET['q'] ?? "") !== "" ? "?q=" . urlencode($_GET['q']) : ""));
}

page_start("Inventory", "inventory.php", $conn);
if (!$shelter) { echo '<p class="empty">You have no shelter assigned yet.</p>'; page_end(); exit; }
$q = trim($_GET['q'] ?? "");
$items = db_query($conn, "SELECT item_id, item_name, item_count FROM inventory WHERE shelter_id = ? AND item_name LIKE ? ORDER BY item_id",
                  "is", [$shelter['shelter_id'], "%" . $q . "%"]);
?>
<div class="cols rev">
    <section class="panel">
        <h2>Inventory</h2>
        <p class="note" style="text-align:center"><?php echo h($shelter['shelter_name']); ?></p>
        <?php if (count($items) === 0): ?>
            <p class="empty"><?php echo $q === "" ? "No items yet. Add one on the right." : "No items match your search."; ?></p>
        <?php else: ?>
        <table class="grid">
            <tr><th>ID</th><th>Item</th><th>In Stock</th><th>Update Count</th></tr>
            <?php foreach ($items as $i): ?>
            <tr>
                <td><?php echo (int)$i['item_id']; ?></td>
                <td><?php echo h($i['item_name']); ?></td>
                <td><?php echo (int)$i['item_count']; ?></td>
                <td><form method="POST" action="inventory.php" class="inline">
                    <input type="hidden" name="action" value="save"><input type="hidden" name="item_id" value="<?php echo (int)$i['item_id']; ?>">
                    <input type="number" name="new_count" min="0" style="width:90px" aria-label="New count for <?php echo h($i['item_name']); ?>" required>
                    <button class="pill small">Save</button></form></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </section>
    <div>
        <form class="searchbar" method="GET" action="inventory.php">
            <input type="search" name="q" value="<?php echo h($q); ?>" placeholder="Search inventory">
        </form>
        <section class="panel">
            <h2>Add Item</h2>
            <form method="POST" action="inventory.php">
                <input type="hidden" name="action" value="add">
                <label for="item_name">Item name:</label><input type="text" id="item_name" name="item_name" placeholder="Enter item name" required>
                <label for="quantity">Quantity:</label><input type="number" id="quantity" name="quantity" min="0" placeholder="Enter quantity" required>
                <div class="center"><button class="pill" type="submit">Add item</button></div>
            </form>
        </section>
    </div>
</div>
<?php page_end(); ?>
