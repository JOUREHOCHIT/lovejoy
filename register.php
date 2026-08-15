<?php
include 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (!$email || !$password || !$name || !$phone) {
        $message = "All fields are required.";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (email, password_hash, name, phone) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$email, $hash, $name, $phone]);
            $message = "Registration successful! You can now log in.";
        } catch (PDOException $e) {
            $message = "This email is already registered.";
        }
    }
}
?>
<h2>Register</h2>

<?php if ($message): ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="post">
    Email: <input type="email" name="email" required><br>
    Full Name: <input type="text" name="name" required><br>
    Phone: <input type="text" name="phone" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Register</button>
</form>
