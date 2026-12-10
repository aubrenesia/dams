<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page_title ?? "Disaster Aid Management System"); ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav>
        <a class="brand" href="index.php">Disaster Aid Management System</a>
        <a href="index.php">Shelters</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role'] === 'Disaster Victim'): ?><a href="my_orders.php">My Orders</a><?php endif; ?>
            <?php if ($_SESSION['role'] === 'Relief Worker'): ?><a href="worker.php">Order Review</a><?php endif; ?>
            <span><?php echo htmlspecialchars($_SESSION['name'] . " (" . $_SESSION['role'] . ")"); ?></span>
            <a href="logout.php">Log out</a>
        <?php else: ?>
            <a href="login.php">Log in</a>
            <a href="signup.php">Sign up</a>
        <?php endif; ?>
    </nav>
    <main>
    <?php
    if (!empty($_SESSION['flash'])) {
        foreach ($_SESSION['flash'] as $m) {
            echo '<div class="flash">' . htmlspecialchars($m) . '</div>';
        }
        unset($_SESSION['flash']);
    }
    ?>
