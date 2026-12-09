<?php
require __DIR__ . '/includes/auth.php';
require_login();

$counts = [];
foreach (['skills', 'experience', 'projects', 'activities'] as $t) {
    $counts[$t] = (int)$conn->query("SELECT COUNT(*) FROM $t")->fetch_row()[0];
}

$page_title = 'Dashboard';
$active = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<p class="lead">Manage everything shown on your public portfolio. Changes appear on <code>index.php</code> immediately.</p>

<div class="card-grid">
    <section class="card">
        <h2>Personal Info</h2>
        <p>Edit your name, title, contact details and summary.</p>
        <a class="btn btn-dark" href="manage_personal_info.php">Edit</a>
    </section>
    <section class="card">
        <h2>Skills <span class="count"><?= $counts['skills'] ?></span></h2>
        <p>View, add, edit and remove skills.</p>
        <a class="btn btn-dark" href="manage_skills.php">Manage</a>
    </section>
    <section class="card">
        <h2>Experience <span class="count"><?= $counts['experience'] ?></span></h2>
        <p>Work history and education entries.</p>
        <a class="btn btn-dark" href="manage_experience.php">Manage</a>
    </section>
    <section class="card">
        <h2>Projects <span class="count"><?= $counts['projects'] ?></span></h2>
        <p>Showcase the things you have built.</p>
        <a class="btn btn-dark" href="manage_projects.php">Manage</a>
    </section>
    <section class="card">
        <h2>Activities <span class="count"><?= $counts['activities'] ?></span></h2>
        <p>Manage your activity titles, dates and links separately from projects.</p>
        <a class="btn btn-dark" href="manage_activities.php">Manage</a>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
