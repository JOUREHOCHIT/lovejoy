<?php
include 'config.php';

$token = $_GET['token'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ? AND used = 0 AND expires_at > NOW()");
$stmt->execute([$token]);
$reset = $stmt->fetch();

if (!$reset) {
    die("Invalid or expired token.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new = $_POST['new_password'];
    $hash = password_hash($new, PASSWORD_DEFAULT);

    $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")
        ->execute([$hash, $reset['user_id']]);

    $pdo->prepare("UPDATE password_resets SET used = 1 WHERE id = ?")
        ->execute([$reset['id']]);

    echo "Password reset complete. <a href='login.php'>Login</a>";
    exit;
}
?>

<h2>Reset Password</h2>
<form method="POST">
    New Password: <input type="password" name="new_password" required>
    <button type="submit">Reset</button>
</form>
