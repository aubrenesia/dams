<?php
include 'auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = trim($_POST['first_name']);
    $last = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $plain = trim($_POST['password']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash("Invalid email format.");
    } elseif (strlen($plain) < 8) {
        flash("Password must be at least 8 characters.");
    } elseif (count(db_query($conn, "SELECT user_id FROM user WHERE email = ?", "s", [$email])) > 0) {
        flash("That email is already registered.");
    } else {
        // Registration is only for disaster victims; workers and admins are created by an administrator.
        db_exec($conn,
            "INSERT INTO user (first_name, last_name, email, password_hash, role) VALUES (?, ?, ?, ?, 'Disaster Victim')",
            "ssss", [$first, $last, $email, password_hash($plain, PASSWORD_DEFAULT)]);
        flash("Registration successful! Please log in.");
        redirect("login.php");
    }
}

auth_start("User Registration", "We are here to help.", "Disaster Aid Management System");
?>
    <form class="box wide" action="signup.php" method="POST">
        <h2>User Registration</h2>
        <div class="form-grid">
            <div><label for="first_name">First Name:</label><input type="text" id="first_name" name="first_name" required></div>
            <div><label for="email">Email:</label><input type="email" id="email" name="email" required></div>
            <div><label for="last_name">Last Name:</label><input type="text" id="last_name" name="last_name" required></div>
            <div><label for="password">Password (8+ characters):</label><input type="password" id="password" name="password" required></div>
        </div>
        <div class="center"><button class="pill" type="submit">Register</button></div>
        <div class="links">Already registered? <a href="login.php">Click Here to Login</a></div>
    </form>
<?php auth_end(); ?>
