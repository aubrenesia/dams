<?php
include 'auth.php';
require_login('Disaster Victim');
$q = trim($_GET['q'] ?? "");
$like = "%" . $q . "%";
$shelters = db_query($conn,
    "SELECT shelter_id, shelter_name, shelter_address FROM shelter
     WHERE shelter_name LIKE ? OR shelter_address LIKE ? ORDER BY shelter_name", "ss", [$like, $like]);

page_start("Shelters", "shelters.php");
?>
<form class="searchbar" method="GET" action="shelters.php">
    <input type="search" name="q" value="<?php echo h($q); ?>" placeholder="Search name or address">
</form>
<div class="cards two">
<?php foreach ($shelters as $s):
    $items = db_query($conn, "SELECT item_name, item_count FROM inventory WHERE shelter_id = ? ORDER BY item_name", "i", [$s['shelter_id']]); ?>
    <section class="card">
        <h3><?php echo h($s['shelter_name']); ?></h3>
        <div class="meta"><?php echo h($s['shelter_address']); ?></div>
        <?php if (count($items) === 0): ?>
            <p class="note">No supplies listed yet.</p>
        <?php else: ?>
        <table class="grid"><tr><th>Item</th><th>#</th></tr>
            <?php foreach (array_slice($items, 0, 3) as $i): ?>
            <tr><td><?php echo h($i['item_name']); ?></td><td><?php echo (int)$i['item_count']; ?></td></tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
        <div class="more"><a class="pill small" href="shelter.php?id=<?php echo (int)$s['shelter_id']; ?>">View Shelter</a></div>
    </section>
<?php endforeach; ?>
</div>
<?php if (count($shelters) === 0): ?><p class="empty">No shelters match "<?php echo h($q); ?>".</p><?php endif; ?>
<?php page_end(); ?>
