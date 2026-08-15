<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower($_POST['email']);

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(16));
        $expires = date("Y-m-d H:i:s", time() + 3600);

        $pdo->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)")
            ->execute([$user['id'], $token, $expires]);

        echo "Reset link: <a href='reset_password.php?token=$token'>Reset Password</a>";
        exit;
    } else {
        echo "Email not found.";
    }
}
?>

<h2>Forgot Password</h2>
<form method="POST">
    Email: <input type="email" name="email" required>
    <button type="submit">Send Reset Link</button>
</form>
