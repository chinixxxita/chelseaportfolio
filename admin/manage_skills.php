<?php
require __DIR__ . '/includes/auth.php';
require_login();

$res = $conn->query('SELECT id, skill_name, category, proficiency FROM skills ORDER BY category, skill_name');
$token = csrf_token();

$page_title = 'Skills';
$active = 'skills';
require __DIR__ . '/includes/header.php';
?>
<div class="toolbar"><a class="btn btn-primary" href="skill_form.php">Add new skill</a></div>

<div class="table-wrap">
<table class="data-table">
    <thead><tr><th>Skill</th><th>Category</th><th>Proficiency</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if ($res->num_rows === 0): ?>
        <tr><td colspan="4" class="empty">No skills yet.</td></tr>
    <?php endif; ?>
    <?php while ($r = $res->fetch_assoc()): ?>
        <tr>
            <td data-label="Skill"><?= e($r['skill_name']) ?></td>
            <td data-label="Category"><?= e($r['category']) ?></td>
            <td data-label="Proficiency">
                <div class="meter"><span style="width: <?= (int)$r['proficiency'] ?>%"></span></div>
                <?= (int)$r['proficiency'] ?>%
            </td>
            <td data-label="Actions" class="actions">
                <a class="btn btn-small" href="skill_form.php?id=<?= (int)$r['id'] ?>">Edit</a>
                <form action="process_skill.php" method="POST" style="display:inline;"
      onsubmit="return confirm('Are you sure you want to delete this skill?');">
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
