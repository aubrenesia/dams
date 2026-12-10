<?php
include 'auth.php';
require_login('Disaster Victim');
$id = (int)($_GET['id'] ?? 0);
$rows = db_query($conn, "SELECT * FROM shelter WHERE shelter_id = ?", "i", [$id]);
if (count($rows) === 0) { flash("Shelter not found."); redirect("shelters.php"); }
$s = $rows[0];
$items = db_query($conn, "SELECT item_name, item_count FROM inventory WHERE shelter_id = ? ORDER BY item_name", "i", [$id]);

page_start($s['shelter_name'], "shelters.php");
?>
<section class="panel">
    <h2><?php echo h($s['shelter_name']); ?></h2>
    <p class="note" style="text-align:center"><?php echo h($s['shelter_address']); ?></p>
    <?php if (count($items) === 0): ?>
        <p class="empty">This shelter has no supplies listed yet.</p>
    <?php else: ?>
    <table class="grid"><tr><th>Item</th><th>In Stock</th></tr>
        <?php foreach ($items as $i): ?>
        <tr><td><?php echo h($i['item_name']); ?></td><td><?php echo (int)$i['item_count']; ?></td></tr>
        <?php endforeach; ?>
    </table>
    <div class="center"><a class="pill" href="request_aid.php?shelter_id=<?php echo $id; ?>">Request Aid From This Shelter</a></div>
    <?php endif; ?>
    <div class="center"><a class="pill ghost small" href="shelters.php">Back to Shelters</a></div>
</section>
<?php page_end(); ?>
