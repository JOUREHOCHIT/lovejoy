<?php
include 'config.php';

// Only logged-in users can access
if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

$errors = [];
$success = "";

// Allowed file extensions
$allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = trim($_POST['comment'] ?? '');
    $contact_method = $_POST['contact_method'] ?? 'email';
    $user_id = $_SESSION['user_id'];
    $filename = null;

    // Basic checks
    if ($comment === '') {
        $errors[] = "Comment is required.";
    }

    if (!in_array($contact_method, ['email', 'phone'], true)) {
        $errors[] = "Invalid contact method.";
    }

    // Handle file upload if a file was selected
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "File upload error code: " . $_FILES['photo']['error'];
        } else {

            $original = $_FILES['photo']['name'];
            $tmp_path = $_FILES['photo']['tmp_name'];

            $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed_ext, true)) {
                $errors[] = "Invalid file type. Please upload JPG, PNG or GIF.";
            } else {
                // Make sure uploads folder exists
                $upload_dir = __DIR__ . '/uploads';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                // Sanitize and build safe filename
                $safe_name = preg_replace('/[^A-Za-z0-9_\.-]/', '_', $original);
                $filename = time() . '_' . $safe_name;
                $target = $upload_dir . '/' . $filename;

                if (!move_uploaded_file($tmp_path, $target)) {
                    $errors[] = "Failed to move uploaded file.";
                }
            }
        }
    }

    // If everything is fine, insert into DB
    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO evaluations (user_id, contact_method, comment, photo_filename)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$user_id, $contact_method, $comment, $filename]);
        $success = "Request submitted successfully.";
    }
}
?>
<h2>Request Evaluation</h2>

<?php foreach ($errors as $e): ?>
    <p style="color:red;"><?php echo htmlspecialchars($e); ?></p>
<?php endforeach; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label>Object details:<br>
        <textarea name="comment" required></textarea>
    </label><br><br>

    <label>Preferred contact:
        <select name="contact_method">
            <option value="email">Email</option>
            <option value="phone">Phone</option>
        </select>
    </label><br><br>

    <label>Photo (optional):
        <input type="file" name="photo" accept=".jpg,.jpeg,.png,.gif">
    </label><br><br>

    <button type="submit">Submit request</button>
</form>
