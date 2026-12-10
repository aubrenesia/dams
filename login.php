<?php
include 'auth.php';
include 'login_common.php';
if (isset($_SESSION['user_id'])) redirect(home_for($_SESSION['role']));
if ($_SERVER["REQUEST_METHOD"] == "POST") attempt_login($conn, 'Disaster Victim');

auth_start("Login", "We are here to help.", "Disaster Aid Management System");
?>
    <form class="box narrow" action="login.php" method="POST">
        <h2>Login</h2>
        <label for="email">User Name (email):</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <div class="center"><button class="pill" type="submit">Enter</button></div>
        <div class="links">
            Relief Worker? <a href="worker_login.php">Click Here to Login</a><br>
            <a href="signup.php">Click Here to Register</a>
        </div>
    </form>
<?php auth_end(); ?>
