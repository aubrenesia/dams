<?php
include 'auth.php';
include 'login_common.php';
if (isset($_SESSION['user_id'])) redirect(home_for($_SESSION['role']));
if ($_SERVER["REQUEST_METHOD"] == "POST") attempt_login($conn, 'Relief Worker');

auth_start("Relief Worker Login", "Heroes who help.", "Inventory Management");
?>
    <form class="box narrow" action="worker_login.php" method="POST">
        <h2>Relief Worker Login</h2>
        <label for="email">User Name (email):</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <div class="center"><button class="pill" type="submit">Enter</button></div>
        <div class="links">Looking for Relief? <a href="login.php">Click Here to Login</a></div>
    </form>
<?php auth_end(); ?>
