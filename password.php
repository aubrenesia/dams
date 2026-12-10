<?php
include 'auth.php';
require_login('Disaster Victim');
$me = current_user($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cur = $_POST['current_password'] ?? ""; $new = $_POST['new_password'] ?? ""; $conf = $_POST['confirm_password'] ?? "";
    if (!password_verify($cur, $me['password_hash'])) {
        flash("Your current password is not correct.");
    } elseif (strlen($new) < 8) {
        flash("The new password must be at least 8 characters.");
    } elseif ($new !== $conf) {
        flash("The new passwords do not match.");
    } else {
        db_exec($conn, "UPDATE user SET password_hash = ? WHERE user_id = ?", "si", [password_hash($new, PASSWORD_DEFAULT), $_SESSION['user_id']]);
        flash("Your password was updated.");
        redirect("profile.php");
    }
    redirect("password.php");
}

page_start("Update Password", "profile.php");
$initials = strtoupper(substr($me['first_name'], 0, 1) . substr($me['last_name'], 0, 1));
?>
<div class="avatar"><?php echo h($initials); ?></div>
<div class="who-name"><?php echo h($me['first_name'] . " " . $me['last_name']); ?></div>
<form class="box wide" action="password.php" method="POST">
    <h2>Update Password</h2>
    <label for="current_password">Enter current password:</label><input type="password" id="current_password" name="current_password" required>
    <label for="new_password">Enter new password:</label><input type="password" id="new_password" name="new_password" required>
    <label for="confirm_password">Confirm new password:</label><input type="password" id="confirm_password" name="confirm_password" required>
    <div class="center"><button class="pill" type="submit">Save Changes</button> <a class="pill ghost" href="profile.php">Cancel</a></div>
</form>
<?php page_end(); ?>
