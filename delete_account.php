<?php
include 'auth.php';
require_login('Disaster Victim');
$me = current_user($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p1 = $_POST['password'] ?? ""; $p2 = $_POST['confirm_password'] ?? "";
    if ($p1 !== $p2 || !password_verify($p1, $me['password_hash'])) {
        flash("The passwords do not match your account password. Your account was not deleted.");
        redirect("delete_account.php");
    }
    // delete accounts and history
    $conn->begin_transaction();
    try {
        db_exec($conn, "DELETE FROM order_request WHERE user_id = ?", "i", [$_SESSION['user_id']]);
        db_exec($conn, "DELETE FROM user WHERE user_id = ? AND role = 'Disaster Victim'", "i", [$_SESSION['user_id']]);
        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
    session_destroy();
    session_start();
    flash("Your account and all of its data were deleted.");
    redirect("login.php");
}

page_start("Delete Account", "profile.php");
$initials = strtoupper(substr($me['first_name'], 0, 1) . substr($me['last_name'], 0, 1));
?>
<div class="avatar"><?php echo h($initials); ?></div>
<div class="who-name"><?php echo h($me['first_name'] . " " . $me['last_name']); ?></div>
<form class="box wide danger" action="delete_account.php" method="POST">
    <h2>DELETE ACCOUNT</h2>
    <p class="note">Are you sure you want to delete your account? This will permanently delete your account and all data, including your orders.</p>
    <label for="password">Enter password to confirm deletion:</label><input type="password" id="password" name="password" required>
    <label for="confirm_password">Confirm password to confirm deletion:</label><input type="password" id="confirm_password" name="confirm_password" required>
    <div class="center"><button class="pill no" type="submit">Delete Account</button> <a class="pill ghost" href="profile.php">Cancel</a></div>
</form>
<?php page_end(); ?>
