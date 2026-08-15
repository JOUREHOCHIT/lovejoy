<?php
include 'config.php';
?>
<h1>Lovejoy Antique Evaluation System</h1>

<?php if (is_logged_in()): ?>
    <p>Logged in as: <?php echo htmlspecialchars($_SESSION['email']); ?></p>
    <a href="request_evaluation.php">Request Evaluation</a><br>
    <?php if (is_admin()): ?>
        <a href="admin_requests.php">Admin – View All Requests</a><br>
    <?php endif; ?>
    <a href="logout.php">Logout</a>
<?php else: ?>
    <a href="register.php">Register</a><br>
    <a href="login.php">Login</a>
<?php endif; ?>
