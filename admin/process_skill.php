<?php
require __DIR__ . '/includes/auth.php';
require_login();

$back = 'manage_skills.php';

// ---- Delete (GET with id + CSRF token) ----
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id < 1 || !csrf_check($_GET['token'] ?? '')) {
        flash('error', 'Invalid delete request.');
        redirect($back);
    }
    try {
        $stmt = $conn->prepare('DELETE FROM skills WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->affected_rows > 0) flash('success', 'Skill deleted.');
        else flash('error', 'Skill not found.');
    } catch (mysqli_sql_exception $ex) {
        flash('error', 'Could not delete the skill.');
    }
    redirect($back);
}

// ---- Add / Update (POST) ----
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($back);
}
if (!csrf_check($_POST['token'] ?? '')) {
    flash('error', 'Security check failed. Please try again.');
    redirect($back);
}

$id = (int)($_POST['id'] ?? 0);
$form = 'skill_form.php' . ($id > 0 ? '?id=' . $id : '');
$data = [
    'skill_name' => post_str('skill_name'),
    'category'   => post_str('category'),
    'proficiency' => post_str('proficiency'),
];

$errors = [];
if ($data['skill_name'] === '' || mb_strlen($data['skill_name']) > 100) $errors[] = 'Skill name is required (max 100 characters).';
if ($data['category'] === '' || mb_strlen($data['category']) > 50) $errors[] = 'Category is required (max 50 characters).';
$prof = filter_var($data['proficiency'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
if ($prof === false) $errors[] = 'Proficiency must be a whole number between 1 and 100.';

if ($errors) {
    keep_old($data);
    flash('error', implode(' ', $errors));
    redirect($form);
}

try {
    if ($id > 0) {
        $stmt = $conn->prepare('UPDATE skills SET skill_name = ?, category = ?, proficiency = ? WHERE id = ?');
        $stmt->bind_param('ssii', $data['skill_name'], $data['category'], $prof, $id);
        $stmt->execute();
        flash('success', 'Skill updated.');
    } else {
        $stmt = $conn->prepare('INSERT INTO skills (skill_name, category, proficiency) VALUES (?, ?, ?)');
        $stmt->bind_param('ssi', $data['skill_name'], $data['category'], $prof);
        $stmt->execute();
        flash('success', 'Skill added.');
    }
} catch (mysqli_sql_exception $ex) {
    keep_old($data);
    flash('error', 'Could not save the skill. Please try again.');
    redirect($form);
}
redirect($back);
