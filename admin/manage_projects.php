<?php
require __DIR__ . '/includes/auth.php';
require_login();

$res = $conn->query('SELECT id, title, tech_stack, project_url, project_date FROM projects ORDER BY project_date DESC, id DESC');
$token = csrf_token();

$page_title = 'Projects';
$active = 'projects';
require __DIR__ . '/includes/header.php';
?>
<div class="toolbar"><a class="btn btn-primary" href="project_form.php">Add new project</a></div>

<div class="table-wrap">
<table class="data-table">
    <thead><tr><th>Title</th><th>Tech stack</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if ($res->num_rows === 0): ?>
        <tr><td colspan="4" class="empty">No projects yet.</td></tr>
    <?php endif; ?>
    <?php while ($r = $res->fetch_assoc()): ?>
        <tr>
            <td data-label="Title"><?= e($r['title']) ?></td>
            <td data-label="Tech stack"><?= e($r['tech_stack']) ?></td>
            <td data-label="Date"><?= $r['project_date'] ? e(date('M Y', strtotime($r['project_date']))) : '&mdash;' ?></td>
            <td data-label="Actions" class="actions">
                <a class="btn btn-small" href="project_form.php?id=<?= (int)$r['id'] ?>">Edit</a>
                <form action="process_project.php" method="POST" style="display:inline;"
      onsubmit="return confirm('Are you sure you want to delete this project?');">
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
