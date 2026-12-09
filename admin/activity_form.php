<?php
require __DIR__ . '/includes/auth.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$row = ['title' => '', 'activity_date' => '', 'activity_url' => ''];
if ($id > 0) {
    $stmt = $conn->prepare('SELECT title, activity_date, activity_url FROM activities WHERE id = ?');
    $stmt->bind_param('i', $id); $stmt->execute(); $found = $stmt->get_result()->fetch_assoc();
    if (!$found) { flash('error', 'Activity not found.'); redirect('manage_activities.php'); }
    $row = array_map(fn($v) => $v ?? '', $found);
}
$row = array_merge($row, take_old());
$page_title = $id > 0 ? 'Edit Activity' : 'Add New Activity';
$active = 'activities';
require __DIR__ . '/includes/header.php';
?>
<form method="post" action="process_activity.php" class="form-card">
<input type="hidden" name="token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $id ?>">
<label for="title">Activity title</label><input type="text" id="title" name="title" maxlength="160" value="<?= e($row['title']) ?>" required>
<label for="activity_date">Date</label><input type="date" id="activity_date" name="activity_date" value="<?= e($row['activity_date']) ?>" required>
<label for="activity_url">Activity link</label><input type="url" id="activity_url" name="activity_url" maxlength="500" value="<?= e($row['activity_url']) ?>" placeholder="https://example.com/activity" required>
<div class="form-actions"><button type="submit" class="btn btn-primary"><?= $id > 0 ? 'Update activity' : 'Add activity' ?></button><a class="btn" href="manage_activities.php">Cancel</a></div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
