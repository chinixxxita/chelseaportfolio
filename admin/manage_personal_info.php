<?php
require __DIR__ . '/includes/auth.php';
require_login();

$stmt = $conn->prepare('SELECT * FROM personal_info ORDER BY id LIMIT 1');
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc() ?: [
    'full_name' => '', 'title' => '', 'email' => '', 'phone' => '',
    'location' => '', 'summary' => '', 'profile_image' => ''
];
$row = array_merge($row, take_old());

$page_title = 'Personal Info';
$active = 'personal_info';
require __DIR__ . '/includes/header.php';
?>
<form method="post" action="process_personal_info.php" class="form-card" enctype="multipart/form-data">
    <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">

    <div class="form-row">
        <div>
            <label for="full_name">Full name</label>
            <input type="text" id="full_name" name="full_name" maxlength="100" value="<?= e($row['full_name']) ?>" required>
        </div>
        <div>
            <label for="title">Title / headline</label>
            <input type="text" id="title" name="title" maxlength="100" value="<?= e($row['title']) ?>" required>
        </div>
    </div>
    <div class="form-row">
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="120" value="<?= e($row['email']) ?>" required>
        </div>
        <div>
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" maxlength="40" value="<?= e($row['phone']) ?>">
        </div>
    </div>
    <label for="location">Location</label>
    <input type="text" id="location" name="location" maxlength="120" value="<?= e($row['location']) ?>">
<label for="profile_image">Profile photo</label>
    <div style="margin:10px 0 14px;">
        <img id="profile-photo-preview" src="<?= !empty($row['profile_image']) && is_file(dirname(__DIR__) . '/' . $row['profile_image']) ? '../' . e($row['profile_image']) : '' ?>" alt="Profile photo preview" style="<?= !empty($row['profile_image']) && is_file(dirname(__DIR__) . '/' . $row['profile_image']) ? 'display:block;' : 'display:none;' ?>width:140px;height:160px;object-fit:cover;border:1px solid #ddd;border-radius:8px;background:#eee">
        <div id="profile-photo-empty" style="<?= !empty($row['profile_image']) && is_file(dirname(__DIR__) . '/' . $row['profile_image']) ? 'display:none;' : 'display:block;' ?>width:140px;height:160px;border:1px dashed #aaa;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#777;text-align:center;padding:12px;">PHOTO<br>PREVIEW</div>
    </div>
    <input type="file" id="profile_image" name="profile_image" accept="image/jpeg,image/png,image/webp">
    <small>Choose a JPG, PNG, or WEBP image (maximum 5 MB). Preview updates as soon as you select a photo.</small>
    <script>
    document.getElementById('profile_image').addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
            alert('Choose a JPG, PNG, or WEBP image up to 5 MB.'); this.value = ''; return;
        }
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('profile-photo-preview');
            preview.src = e.target.result; preview.style.display = 'block';
            document.getElementById('profile-photo-empty').style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
    </script>
    <label for="summary">Summary</label>
    <textarea id="summary" name="summary" rows="6"><?= e($row['summary']) ?></textarea>

    <button type="submit" class="btn btn-primary">Save changes</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
