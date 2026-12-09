<?php
require __DIR__ . '/includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$row = ['title' => '', 'description' => '', 'tech_stack' => '', 'project_url' => '', 'project_date' => ''];

if ($id > 0) {
    $stmt = $conn->prepare('SELECT title, description, tech_stack, project_url, project_date FROM projects WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $found = $stmt->get_result()->fetch_assoc();
    if (!$found) {
        flash('error', 'Project not found.');
        redirect('manage_projects.php');
    }
    $row = array_map(function ($v) { return $v ?? ''; }, $found);
}
$row = array_merge($row, take_old());

$page_title = $id > 0 ? 'Edit Project' : 'Add New Project';
$active = 'projects';
require __DIR__ . '/includes/header.php';
?>
<form method="post" action="process_project.php" class="form-card">
    <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= $id ?>">

    <label for="title">Project title</label>
    <input type="text" id="title" name="title" maxlength="120" value="<?= e($row['title']) ?>" required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5"><?= e($row['description']) ?></textarea>

    <label for="tech_stack">Tech stack <span class="muted">(comma separated)</span></label>
    <input type="text" id="tech_stack" name="tech_stack" maxlength="255" value="<?= e($row['tech_stack']) ?>">

    <div class="form-row">
        <div>
            <label for="project_url">Project URL <span class="muted">(clickable from your portfolio)</span></label>
            <input type="url" id="project_url" name="project_url" maxlength="255" value="<?= e($row['project_url']) ?>">
        </div>
        <div>
            <label for="project_date">Date completed</label>
            <input type="date" id="project_date" name="project_date" value="<?= e($row['project_date']) ?>">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $id > 0 ? 'Update project' : 'Add project' ?></button>
        <a class="btn" href="manage_projects.php">Cancel</a>
    </div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
