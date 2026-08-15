<?php
include 'config.php';

if (!is_admin()) {
    die("Access denied.");
}

$stmt = $pdo->query("
    SELECT e.*, u.email
    FROM evaluations e
    JOIN users u ON e.user_id = u.id
    ORDER BY e.id DESC
");

$rows = $stmt->fetchAll();
?>

<h2>Admin: All Evaluation Requests</h2>

<table border="1">
<tr>
    <th>User Email</th>
    <th>Comment</th>
    <th>Contact Method</th>
    <th>Photo</th>
    <th>Date</th>
</tr>

<?php foreach ($rows as $r): ?>
<tr>
    <td><?= htmlspecialchars($r['email']) ?></td>
    <td><?= htmlspecialchars($r['comment']) ?></td>
    <td><?= $r['contact_method'] ?></td>
    <td>
        <?php if ($r['photo_filename']): ?>
            <img src="uploads/<?= $r['photo_filename'] ?>" width="100">
        <?php endif; ?>
    </td>
    <td><?= $r['created_at'] ?></td>
</tr>
<?php endforeach; ?>
</table>
