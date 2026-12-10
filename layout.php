<?php
function flash_messages() {
    if (!empty($_SESSION['flash'])) {
        foreach ($_SESSION['flash'] as $m) echo '<div class="flash">' . htmlspecialchars($m) . '</div>';
        unset($_SESSION['flash']);
    }
}

// login/registration pages
function auth_start($title, $tagline, $subtitle) {
    ?><!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($title); ?> - DAMS</title><link rel="stylesheet" href="styles.css"></head>
<body class="auth"><div class="red-layer"><div class="white-layer">
    <img class="logo-img" src="images/logo.png" alt="DAMS logo">
    <div class="logo">DAMS</div>
    <div class="subtitle"><?php echo htmlspecialchars($subtitle); ?></div>
    <div class="tagline"><?php echo htmlspecialchars($tagline); ?></div>
    <?php flash_messages(); ?>
<?php
}
function auth_end() { echo "</div></div></body></html>"; }

// logged in
function page_start($title, $active, $conn = null) {
    $worker = ($_SESSION['role'] ?? "") === 'Relief Worker';
    $tabs = $worker
        ? ["worker_dashboard.php" => "Dashboard", "aid_requests.php" => "Aid Requests", "inventory.php" => "Inventory", "order_history.php" => "Order History"]
        : ["dashboard.php" => "Dashboard", "shelters.php" => "Shelters", "request_aid.php" => "Request Aid", "my_orders.php" => "My Orders", "profile.php" => "Profile"];
    ?><!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($title); ?> - DAMS</title><link rel="stylesheet" href="styles.css"></head>
<body class="app <?php echo $worker ? 'worker' : 'victim'; ?>">
<header class="top">
    <div class="brand">
        <img class="logo-img small" src="images/logo.png" alt="DAMS logo">
        <div class="logo small">DAMS</div>
        <div class="brand-text">
            <div class="subtitle"><?php echo $worker ? "Inventory Management" : "Disaster Aid Management System"; ?></div>
            <div class="tagline"><?php echo $worker ? "Heroes who help." : "We are here to help."; ?></div>
        </div>
    </div>
    <div class="who">
        <div class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? ""); ?>!</div>
        <?php if ($worker && $conn): $list = managed_shelters($conn); ?>
        <form method="POST" action="set_shelter.php" class="inline shelter-switch">
            <input type="hidden" name="return" value="<?php echo htmlspecialchars($active); ?>">
            <select name="shelter_id" onchange="this.form.submit()" aria-label="Shelter">
                <?php foreach ($list as $s): ?>
                <option value="<?php echo (int)$s['shelter_id']; ?>" <?php echo (isset($_SESSION['shelter_id']) && (int)$_SESSION['shelter_id'] === (int)$s['shelter_id']) ? "selected" : ""; ?>><?php echo htmlspecialchars($s['shelter_name']); ?></option>
                <?php endforeach; ?>
            </select>
            <noscript><button class="pill small">View Shelter</button></noscript>
        </form>
        <?php endif; ?>
        <a class="pill small" href="logout.php?to=<?php echo $worker ? 'worker_login.php' : 'login.php'; ?>">Log Out</a>
    </div>
</header>
<nav class="tabs">
    <?php foreach ($tabs as $file => $label): ?>
    <a class="pill tab <?php echo $file === $active ? 'active' : ''; ?>" href="<?php echo $file; ?>"><?php echo $label; ?></a>
    <?php endforeach; ?>
</nav>
<main>
    <?php flash_messages(); ?>
<?php
}
function page_end() { echo "</main>\n<footer class=\"foot\">DAMS</footer>\n</body></html>"; }
?>
