<?php
require __DIR__ . '/includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$row = ['entry_type' => 'Work', 'title' => '', 'organization' => '', 'start_date' => '', 'end_date' => '', 'description' => ''];

if ($id > 0) {
    $stmt = $conn->prepare('SELECT entry_type, title, organization, start_date, end_date, description FROM experience WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $found = $stmt->get_result()->fetch_assoc();
    if (!$found) {
        flash('error', 'Entry not found.');
        redirect('manage_experience.php');
    }
    $row = $found;
    $row['end_date'] = $row['end_date'] ?? '';
}
$row = array_merge($row, take_old());

$page_title = $id > 0 ? 'Edit Entry' : 'Add New Entry';
$active = 'experience';
require __DIR__ . '/includes/header.php';
?>
<form method="post" action="process_experience.php" class="form-card">
    <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= $id ?>">

    <label for="entry_type">Type</label>
    <select id="entry_type" name="entry_type">
        <?php foreach (['Work', 'Education'] as $t): ?>
            <option value="<?= $t ?>" <?= $row['entry_type'] === $t ? 'selected' : '' ?>><?= $t ?></option>
        <?php endforeach; ?>
    </select>

    <div class="form-row">
        <div>
            <label for="title">Title / degree</label>
            <input type="text" id="title" name="title" maxlength="120" value="<?= e($row['title']) ?>" required>
        </div>
        <div>
            <label for="organization">Company / school</label>
            <input type="text" id="organization" name="organization" maxlength="120" value="<?= e($row['organization']) ?>" required>
        </div>
    </div>

    <div class="form-row">
        <div>
            <label for="start_date">Start date</label>
            <input type="date" id="start_date" name="start_date" value="<?= e($row['start_date']) ?>" required>
        </div>
        <div>
            <label for="end_date">End date <span class="muted">(leave empty if ongoing)</span></label>
            <input type="date" id="end_date" name="end_date" value="<?= e($row['end_date']) ?>">
        </div>
    </div>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5"><?= e($row['description']) ?></textarea>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $id > 0 ? 'Update entry' : 'Add entry' ?></button>
        <a class="btn" href="manage_experience.php">Cancel</a>
    </div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
