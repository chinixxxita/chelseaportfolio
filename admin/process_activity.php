<?php
require __DIR__ . '/includes/auth.php';
require_login();
$back = 'manage_activities.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id < 1 || !csrf_check($_POST['token'] ?? '')) { flash('error', 'Invalid delete request.'); redirect($back); }
    $stmt = $conn->prepare('DELETE FROM activities WHERE id = ?'); $stmt->bind_param('i', $id); $stmt->execute();
    flash($stmt->affected_rows ? 'success' : 'error', $stmt->affected_rows ? 'Activity deleted.' : 'Activity not found.'); redirect($back);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect($back);
if (!csrf_check($_POST['token'] ?? '')) { flash('error', 'Security check failed. Please try again.'); redirect($back); }
$id = (int)($_POST['id'] ?? 0);
$data = ['title' => post_str('title'), 'activity_date' => post_str('activity_date'), 'activity_url' => post_str('activity_url')];
$errors = [];
if ($data['title'] === '' || mb_strlen($data['title']) > 160) $errors[] = 'Activity title is required (max 160 characters).';
if (!valid_date($data['activity_date'])) $errors[] = 'Please enter a valid activity date.';
if ($data['activity_url'] === '' || mb_strlen($data['activity_url']) > 500 || !filter_var($data['activity_url'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $data['activity_url'])) $errors[] = 'Please enter a valid http(s) activity link.';
$form = 'activity_form.php' . ($id > 0 ? '?id=' . $id : '');
if ($errors) { keep_old($data); flash('error', implode(' ', $errors)); redirect($form); }
try {
    if ($id > 0) { $stmt = $conn->prepare('UPDATE activities SET title = ?, activity_date = ?, activity_url = ? WHERE id = ?'); $stmt->bind_param('sssi', $data['title'], $data['activity_date'], $data['activity_url'], $id); $stmt->execute(); flash('success', 'Activity updated.'); }
    else { $stmt = $conn->prepare('INSERT INTO activities (title, activity_date, activity_url) VALUES (?, ?, ?)'); $stmt->bind_param('sss', $data['title'], $data['activity_date'], $data['activity_url']); $stmt->execute(); flash('success', 'Activity added.'); }
} catch (mysqli_sql_exception $ex) { keep_old($data); flash('error', 'Could not save the activity. Please try again.'); redirect($form); }
redirect($back);
