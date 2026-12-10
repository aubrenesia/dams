<?php
include 'auth.php';
require_login('Disaster Victim');
$me = current_user($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = trim($_POST['first_name']); $last = trim($_POST['last_name']);
    $email = trim($_POST['email']); $addr = trim($_POST['user_address']);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash("Invalid email format.");
    } elseif (count(db_query($conn, "SELECT user_id FROM user WHERE email = ? AND user_id <> ?", "si", [$email, $_SESSION['user_id']])) > 0) {
        flash("That email is already used by another account.");
    } else {
        db_exec($conn, "UPDATE user SET first_name = ?, last_name = ?, email = ?, user_address = ? WHERE user_id = ?",
                "ssssi", [$first, $last, $email, $addr, $_SESSION['user_id']]);
        $_SESSION['name'] = $first;
        flash("Your changes were saved.");
    }
    redirect("profile.php");
}

page_start("Profile", "profile.php");
$initials = strtoupper(substr($me['first_name'], 0, 1) . substr($me['last_name'], 0, 1));
?>
<div class="avatar"><?php echo h($initials); ?></div>
<div class="who-name"><?php echo h($me['first_name'] . " " . $me['last_name']); ?></div>
<div class="cols rev">
    <section class="panel">
        <h2>Account Information</h2>
        <form action="profile.php" method="POST">
            <div class="form-grid">
                <div><label for="first_name">First Name:</label><input type="text" id="first_name" name="first_name" value="<?php echo h($me['first_name']); ?>" required></div>
                <div><label for="last_name">Last Name:</label><input type="text" id="last_name" name="last_name" value="<?php echo h($me['last_name']); ?>" required></div>
                <div><label for="email">Email:</label><input type="email" id="email" name="email" value="<?php echo h($me['email']); ?>" required></div>
                <div><label for="user_address">Default Address:</label><input type="text" id="user_address" name="user_address" value="<?php echo h($me['user_address']); ?>"></div>
            </div>
            <div class="center"><button class="pill" type="submit">Save Changes</button></div>
        </form>
    </section>
    <div>
        <section class="panel">
            <div class="subhead">Update Password</div>
            <p class="note">Update the password you use to log in.</p>
            <a class="pill small" href="password.php">Update Password</a>
        </section>
        <section class="panel danger">
            <div class="subhead">DELETE ACCOUNT</div>
            <p class="note">Permanently delete account and all data.</p>
            <a class="pill small no" href="delete_account.php">Delete Account</a>
        </section>
    </div>
</div>
<?php page_end(); ?>
