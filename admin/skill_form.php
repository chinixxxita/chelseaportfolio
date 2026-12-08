<?php
require __DIR__ . '/includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$row = ['skill_name' => '', 'category' => 'General', 'proficiency' => 50];

if ($id > 0) {
    $stmt = $conn->prepare('SELECT skill_name, category, proficiency FROM skills WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $found = $stmt->get_result()->fetch_assoc();
    if (!$found) {
        flash('error', 'Skill not found.');
        redirect('manage_skills.php');
    }
    $row = $found;
}
$row = array_merge($row, take_old());

$page_title = $id > 0 ? 'Edit Skill' : 'Add New Skill';
$active = 'skills';
require __DIR__ . '/includes/header.php';
?>
<form method="post" action="process_skill.php" class="form-card">
    <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= $id ?>">

    <label for="skill_name">Skill name</label>
    <input type="text" id="skill_name" name="skill_name" maxlength="100" value="<?= e($row['skill_name']) ?>" required>

    <label for="category">Category</label>
    <input type="text" id="category" name="category" maxlength="50" value="<?= e($row['category']) ?>" required>

    <label for="proficiency">Proficiency (1&ndash;100)</label>
    <input type="number" id="proficiency" name="proficiency" min="1" max="100" value="<?= e($row['proficiency']) ?>" required>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $id > 0 ? 'Update skill' : 'Add skill' ?></button>
        <a class="btn" href="manage_skills.php">Cancel</a>
    </div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
