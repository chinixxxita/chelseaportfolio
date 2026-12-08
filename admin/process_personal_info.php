<?php
require __DIR__ . '/includes/auth.php';
require_login();

$back = 'manage_personal_info.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($back);
}
if (!csrf_check($_POST['token'] ?? '')) {
    flash('error', 'Security check failed. Please try again.');
    redirect($back);
}

$data = [
    'full_name' => post_str('full_name'),
    'title'     => post_str('title'),
    'email'     => post_str('email'),
    'phone'     => post_str('phone'),
    'location'  => post_str('location'),
    'summary'   => post_str('summary'),
];

$errors = [];
$profileImage = '';
$hasNewImage = isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE;
if ($hasNewImage) {
    $file = $_FILES['profile_image'];
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
        $errors[] = 'Profile photo upload failed or exceeds 5 MB.';
    } else {
        $imageInfo = @getimagesize($file['tmp_name']);
        $mime = $imageInfo['mime'] ?? '';
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!$imageInfo || !isset($extensions[$mime])) {
            $errors[] = 'Profile photo must be a JPG, PNG, or WEBP image.';
        } else {
            $uploadDir = dirname(__DIR__) . '/uploads';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                $errors[] = 'Could not create the photo upload folder.';
            } else {
                $profileImage = 'uploads/profile-' . bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
            }
        }
    }
}

if ($data['full_name'] === '' || mb_strlen($data['full_name']) > 100) $errors[] = 'Full name is required (max 100 characters).';
if ($data['title'] === '' || mb_strlen($data['title']) > 100) $errors[] = 'Title is required (max 100 characters).';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 120) $errors[] = 'Please enter a valid email address.';
if (mb_strlen($data['phone']) > 40) $errors[] = 'Phone is too long (max 40 characters).';
if (mb_strlen($data['location']) > 120) $errors[] = 'Location is too long (max 120 characters).';

if ($errors) {
    keep_old($data);
    flash('error', implode(' ', $errors));
    redirect($back);
}

try {
    $stmt = $conn->prepare('SELECT id FROM personal_info ORDER BY id LIMIT 1');
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();

    if ($existing) {
        if ($hasNewImage && $profileImage !== '') {
            $stmt = $conn->prepare('UPDATE personal_info SET full_name=?, title=?, email=?, phone=?, location=?, summary=?, profile_image=? WHERE id=?');
            $stmt->bind_param('sssssssi', $data['full_name'], $data['title'], $data['email'], $data['phone'],
                $data['location'], $data['summary'], $profileImage, $existing['id']);
        } else {
            $stmt = $conn->prepare('UPDATE personal_info SET full_name=?, title=?, email=?, phone=?, location=?, summary=? WHERE id=?');
            $stmt->bind_param('ssssssi', $data['full_name'], $data['title'], $data['email'], $data['phone'],
                $data['location'], $data['summary'], $existing['id']);
        }
    } else {
        $stmt = $conn->prepare('INSERT INTO personal_info (full_name, title, email, phone, location, summary, profile_image) VALUES (?,?,?,?,?,?,?)');
        $stmt->bind_param('sssssss', $data['full_name'], $data['title'], $data['email'], $data['phone'],
            $data['location'], $data['summary'], $profileImage);
    }
    if ($hasNewImage && $profileImage !== '' && !move_uploaded_file($file['tmp_name'], dirname(__DIR__) . '/' . $profileImage)) {
        throw new RuntimeException('Profile photo could not be saved.');
    }
    $stmt->execute();
    flash('success', 'Personal info saved.');
} catch (mysqli_sql_exception $ex) {
    keep_old($data);
    flash('error', 'Could not save your changes. Please try again.');
}
redirect($back);
