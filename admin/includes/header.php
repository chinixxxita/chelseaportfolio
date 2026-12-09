<?php
// Expects: $page_title (string), $active (string)
$flash = get_flash();
$nav = [
    'dashboard'     => ['dashboard.php', 'Dashboard'],
    'personal_info' => ['manage_personal_info.php', 'Personal Info'],
    'skills'        => ['manage_skills.php', 'Skills'],
    'experience'    => ['manage_experience.php', 'Experience'],
    'projects'      => ['manage_projects.php', 'Projects'],
    'activities'    => ['manage_activities.php', 'Activities'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | Portfolio Admin</title>
    <link rel="stylesheet" href="admin_style.css?v=20261202-full-editorial">
</head>
<body>
<div class="topbar">
    <button type="button" class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false" onclick="toggleNav(this)">Menu</button>
    <span class="topbar-title">Portfolio Admin</span>
</div>
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            Portfolio Admin
            <small>Signed in as <?= e($_SESSION['admin_user'] ?? '') ?></small>
        </div>
        <nav>
            <?php foreach ($nav as $key => [$href, $label]): ?>
                <a href="<?= $href ?>" class="<?= $active === $key ? 'active' : '' ?>"><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="side-foot">
            <a href="../index.php" target="_blank" rel="noopener">View public site</a>
            <a href="logout.php">Log out</a>
        </div>
    </aside>
    <main class="content">
        <h1><?= e($page_title) ?></h1>
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['msg']) ?></div>
        <?php endif; ?>
