<?php
function attempt_login($conn, $role) {
    $email = trim($_POST['email'] ?? "");
    $plain = trim($_POST['password'] ?? "");
    $rows = db_query($conn, "SELECT user_id, password_hash, role, first_name FROM user WHERE email = ?", "s", [$email]);
    if (count($rows) === 0 || !password_verify($plain, $rows[0]['password_hash'])) {
        flash("Invalid user name or password.");
        return false;
    }
    if ($rows[0]['role'] !== $role) {
        flash($role === 'Relief Worker'
            ? "That is not a relief worker account. Disaster victims log in on the main login page."
            : "That is a staff account. Relief workers log in on the relief worker login page.");
        return false;
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$rows[0]['user_id'];
    $_SESSION['role'] = $rows[0]['role'];
    $_SESSION['name'] = $rows[0]['first_name'];
    redirect(home_for($role));
}
?>
