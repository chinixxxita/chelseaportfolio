<?php
require __DIR__ . '/includes/auth.php';
require_login();

$back = 'manage_projects.php';

// ---- Delete ----
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id < 1 || !csrf_check($_GET['token'] ?? '')) {
        flash('error', 'Invalid delete request.');
        redirect($back);
    }
    try {
        $stmt = $conn->prepare('DELETE FROM projects WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->affected_rows > 0) flash('success', 'Project deleted.');
        else flash('error', 'Project not found.');
    } catch (mysqli_sql_exception $ex) {
        flash('error', 'Could not delete the project.');
    }
    redirect($back);
}

// ---- Add / Update ----
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($back);
}
if (!csrf_check($_POST['token'] ?? '')) {
    flash('error', 'Security check failed. Please try again.');
    redirect($back);
}

$id = (int)($_POST['id'] ?? 0);
$form = 'project_form.php' . ($id > 0 ? '?id=' . $id : '');
$data = [
    'title'        => post_str('title'),
    'description'  => post_str('description'),
    'tech_stack'   => post_str('tech_stack'),
    'project_url'  => post_str('project_url'),
    'project_date' => post_str('project_date'),
];

$errors = [];
if ($data['title'] === '' || mb_strlen($data['title']) > 120) $errors[] = 'Title is required (max 120 characters).';
if (mb_strlen($data['tech_stack']) > 255) $errors[] = 'Tech stack is too long (max 255 characters).';
if ($data['project_url'] !== '' && (!preg_match('#^https?://#i', $data['project_url']) || !filter_var($data['project_url'], FILTER_VALIDATE_URL) || mb_strlen($data['project_url']) > 255)) {
    $errors[] = 'Project URL must be a valid http(s) URL.';
}
if ($data['project_date'] !== '' && !valid_date($data['project_date'])) $errors[] = 'Please enter a valid date.';

if ($errors) {
    keep_old($data);
    flash('error', implode(' ', $errors));
    redirect($form);
}

$url  = $data['project_url'] === '' ? null : $data['project_url'];
$date = $data['project_date'] === '' ? null : $data['project_date'];

try {
    if ($id > 0) {
        $stmt = $conn->prepare('UPDATE projects SET title = ?, description = ?, tech_stack = ?, project_url = ?, project_date = ? WHERE id = ?');
        $stmt->bind_param('sssssi', $data['title'], $data['description'], $data['tech_stack'], $url, $date, $id);
        $stmt->execute();
        flash('success', 'Project updated.');
    } else {
        $stmt = $conn->prepare('INSERT INTO projects (title, description, tech_stack, project_url, project_date) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $data['title'], $data['description'], $data['tech_stack'], $url, $date);
        $stmt->execute();
        flash('success', 'Project added.');
    }
} catch (mysqli_sql_exception $ex) {
    keep_old($data);
    flash('error', 'Could not save the project. Please try again.');
    redirect($form);
}
redirect($back);
