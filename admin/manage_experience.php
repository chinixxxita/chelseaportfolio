<?php
require __DIR__ . '/includes/auth.php';
require_login();

$res = $conn->query('SELECT id, entry_type, title, organization, start_date, end_date FROM experience ORDER BY start_date DESC');
$token = csrf_token();

$page_title = 'Experience';
$active = 'experience';
require __DIR__ . '/includes/header.php';
?>
<div class="toolbar"><a class="btn btn-primary" href="experience_form.php">Add new entry</a></div>

<div class="table-wrap">
<table class="data-table">
    <thead><tr><th>Type</th><th>Title</th><th>Organization</th><th>Period</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if ($res->num_rows === 0): ?>
        <tr><td colspan="5" class="empty">No entries yet.</td></tr>
    <?php endif; ?>
    <?php while ($r = $res->fetch_assoc()): ?>
        <tr>
            <td data-label="Type"><span class="badge"><?= e($r['entry_type']) ?></span></td>
            <td data-label="Title"><?= e($r['title']) ?></td>
            <td data-label="Organization"><?= e($r['organization']) ?></td>
            <td data-label="Period"><?= e(date('M Y', strtotime($r['start_date']))) ?> &ndash; <?= $r['end_date'] ? e(date('M Y', strtotime($r['end_date']))) : 'Present' ?></td>
            <td data-label="Actions" class="actions">
                <a class="btn btn-small" href="experience_form.php?id=<?= (int)$r['id'] ?>">Edit</a>
                <form action="process_experience.php" method="POST" style="display:inline;"
      onsubmit="return confirm('Are you sure you want to delete this entry?');">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <button type="submit" class="btn btn-small btn-danger">Delete</button>
</form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
