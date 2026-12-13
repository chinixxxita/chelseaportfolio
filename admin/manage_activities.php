<?php
require __DIR__ . '/includes/auth.php';
require_login();
$res = $conn->query('SELECT id, title, activity_date, activity_url FROM activities ORDER BY activity_date DESC, id DESC');
$token = csrf_token();
$page_title = 'Activities';
$active = 'activities';
require __DIR__ . '/includes/header.php';
?>
<div class="toolbar"><a class="btn btn-primary" href="activity_form.php">Add new activity</a></div>
<div class="table-wrap"><table class="data-table">
<thead><tr><th>Activity title</th><th>Date</th><th>Link</th><th>Actions</th></tr></thead><tbody>
<?php if ($res->num_rows === 0): ?><tr><td colspan="4" class="empty">No activities yet.</td></tr><?php endif; ?>
<?php while ($r = $res->fetch_assoc()): ?>
<tr><td data-label="Activity title"><?= e($r['title']) ?></td><td data-label="Date"><?= e(date('M d, Y', strtotime($r['activity_date']))) ?></td><td data-label="Link"><a href="<?= e($r['activity_url']) ?>" class="activity-admin-link">Open link</a></td><td data-label="Actions" class="actions"><form action="process_activity.php" method="POST" style="display:inline;"
      onsubmit="return confirm('Delete this activity?');">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <button type="submit" class="btn btn-small btn-danger">Delete</button>
</form>
<?php endwhile; ?>
</tbody></table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
