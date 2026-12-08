<?php
require __DIR__ . '/includes/auth.php';
require_login();

$back = 'manage_experience.php';

// ---- Delete ----
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id < 1 || !csrf_check($_GET['token'] ?? '')) {
        flash('error', 'Invalid delete request.');
        redirect($back);
    }
    try {
        $stmt = $conn->prepare('DELETE FROM experience WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->affected_rows > 0) flash('success', 'Entry deleted.');
        else flash('error', 'Entry not found.');
    } catch (mysqli_sql_exception $ex) {
        flash('error', 'Could not delete the entry.');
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
$form = 'experience_form.php' . ($id > 0 ? '?id=' . $id : '');
$data = [
    'entry_type'   => post_str('entry_type'),
    'title'        => post_str('title'),
    'organization' => post_str('organization'),
    'start_date'   => post_str('start_date'),
    'end_date'     => post_str('end_date'),
    'description'  => post_str('description'),
];

$errors = [];
if (!in_array($data['entry_type'], ['Work', 'Education'], true)) $errors[] = 'Type must be Work or Education.';
if ($data['title'] === '' || mb_strlen($data['title']) > 120) $errors[] = 'Title is required (max 120 characters).';
if ($data['organization'] === '' || mb_strlen($data['organization']) > 120) $errors[] = 'Company / school is required (max 120 characters).';
if (!valid_date($data['start_date'])) $errors[] = 'Please enter a valid start date.';
if ($data['end_date'] !== '') {
    if (!valid_date($data['end_date'])) $errors[] = 'Please enter a valid end date.';
    elseif (valid_date($data['start_date']) && $data['end_date'] < $data['start_date']) $errors[] = 'End date cannot be before the start date.';
}

if ($errors) {
    keep_old($data);
    flash('error', implode(' ', $errors));
    redirect($form);
}

$end = $data['end_date'] === '' ? null : $data['end_date'];

try {
    if ($id > 0) {
        $stmt = $conn->prepare('UPDATE experience SET entry_type = ?, title = ?, organization = ?, start_date = ?, end_date = ?, description = ? WHERE id = ?');
        $stmt->bind_param('ssssssi', $data['entry_type'], $data['title'], $data['organization'], $data['start_date'], $end, $data['description'], $id);
        $stmt->execute();
        flash('success', 'Entry updated.');
    } else {
        $stmt = $conn->prepare('INSERT INTO experience (entry_type, title, organization, start_date, end_date, description) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssss', $data['entry_type'], $data['title'], $data['organization'], $data['start_date'], $end, $data['description']);
        $stmt->execute();
        flash('success', 'Entry added.');
    }
} catch (mysqli_sql_exception $ex) {
    keep_old($data);
    flash('error', 'Could not save the entry. Please try again.');
    redirect($form);
}
redirect($back);
