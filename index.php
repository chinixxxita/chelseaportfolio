<?php
require __DIR__ . '/db.php';
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$me = $conn->query('SELECT * FROM personal_info ORDER BY id LIMIT 1')->fetch_assoc() ?: [
    'full_name' => 'Your Name', 'title' => '', 'email' => '', 'phone' => '', 'location' => '',
    'summary' => '', 'profile_image' => ''
];
$skills = $conn->query('SELECT skill_name, category, proficiency FROM skills ORDER BY category, proficiency DESC');
$grouped = [];
while ($s = $skills->fetch_assoc()) { $grouped[$s['category']][] = $s; }
$experience = $conn->query('SELECT * FROM experience ORDER BY start_date DESC');
$projects = $conn->query('SELECT * FROM projects ORDER BY project_date DESC, id DESC');
$activities = $conn->query('SELECT id, title, activity_date, activity_url FROM activities ORDER BY activity_date DESC, id DESC');
$activityRows = [];
while ($a = $activities->fetch_assoc()) { $activityRows[] = $a; }
$projectRows = [];
while ($p = $projects->fetch_assoc()) { $projectRows[] = $p; }
$experienceRows = [];
while ($x = $experience->fetch_assoc()) { $experienceRows[] = $x; }
$profileImage = !empty($me['profile_image']) && is_file(__DIR__ . '/' . $me['profile_image']) ? $me['profile_image'] : 'uploads/profile-new-portrait.webp';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#100d0d">
    <title><?= e($me['full_name']) ?></title>
    <link rel="stylesheet" href="style.css?v=20261213-skills-percent">
</head>
<body>
<header class="hero" id="top">
    <div class="wrap hero-topline"><span><?= e($me['title'] ?: 'UI / UX & WEB DESIGNER') ?></span><span>WELCOME</span></div>
    <div class="wrap hero-main">
        <div class="hero-word">Hi, I'm</div>
        <div class="hero-stage">
            <div class="hero-intro">
                <h1><?= e($me['full_name']) ?></h1>
                <p class="role"><?= e($me['title']) ?></p>
                <p class="summary"><?= nl2br(e($me['summary'])) ?></p>
                <a class="availability" href="#contact">AVAILABLE FOR OPPORTUNITIES <span>✦</span></a>
            </div>
            <figure class="portrait-frame">
                <?php if ($profileImage): ?>
                    <img src="<?= e($profileImage) ?>?v=<?= (int)@filemtime(__DIR__ . '/' . $profileImage) ?>" alt="Portrait of <?= e($me['full_name']) ?>">
                <?php else: ?>
                    <div class="portrait-placeholder"><span>YOUR<br>PORTRAIT</span><small>UPLOAD A LIVE PHOTO IN ADMIN</small></div>
                <?php endif; ?>
                <figcaption>01 — THE CREATIVE BEHIND THE WORK</figcaption>
            </figure>
            <p class="hero-note">DESIGNING WITH PURPOSE<br>CREATING WITH INTENTION</p>
        </div>
        <div class="hero-bottom"><span><?= e($me['location'] ?: 'BASED ANYWHERE') ?></span><span>✦ &nbsp; OPEN TO OPPORTUNITIES</span></div>
    </div>
    <span class="floral floral-one" aria-hidden="true"></span><span class="floral floral-two" aria-hidden="true"></span>
</header>
<nav class="site-nav" aria-label="Sections"><div class="wrap"><a href="#top">Home</a><a href="#projects">Selected Projects</a><a href="#activities">Activities</a><a href="#process">My Process</a><a href="#skills">Tools & Skills</a><a href="#experience">Journey</a><a href="#contact">Contact</a></div></nav>

<section class="projects-section" id="projects">
    <div class="wrap section-frame">
        <div class="section-kicker"><span>SELECTED PROJECTS ✦</span><a href="#contact">LET'S WORK TOGETHER ↗</a></div>
        <?php if (!$projectRows): ?><p class="empty">Your selected projects will appear here when added in the admin dashboard.</p><?php else: ?>
        <div class="project-grid">
            <?php foreach ($projectRows as $i => $p): ?>
            <article class="project-card">
                <?php if (!empty($p['project_url'])): ?>
                <a class="project-card-link" href="<?= e($p['project_url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="View <?= e($p['title']) ?> project (opens in a new tab)">
                <?php else: ?>
                <div class="project-card-link project-card-no-link">
                <?php endif; ?>
                    <div class="project-heading"><span><?= sprintf('%02d', $i + 1) ?></span><span><?= e($p['project_date'] ? date('Y', strtotime($p['project_date'])) : 'SELECTED WORK') ?></span></div>
                    <div class="project-art art-<?= $i % 3 ?>">
                        <span class="art-index">PROJECT / <?= sprintf('%02d', $i + 1) ?></span>
                        <strong><?= e($p['title']) ?></strong>
                        <span class="art-caption"><?= e($p['tech_stack'] ?: 'CREATIVE DEVELOPMENT') ?></span>
                        <span class="art-orbit" aria-hidden="true"></span>
                    </div>
                    <h3><?= e($p['title']) ?></h3>
                    <?php if ($p['description']): ?><p><?= e($p['description']) ?></p><?php endif; ?>
                    <?php if ($p['tech_stack']): ?><div class="project-tags"><?php foreach (array_filter(array_map('trim', explode(',', $p['tech_stack']))) as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></div><?php endif; ?>
                    <?php if (!empty($p['project_url'])): ?><span class="project-visit">VIEW PROJECT ↗</span><?php endif; ?>
                <?php if (!empty($p['project_url'])): ?>
                </a>
                <?php else: ?>
                </div>
                <?php endif; ?>
            </article>
            <?php endforeach; ?>
        </div><?php endif; ?>
    </div>
</section>

<section class="activities-section" id="activities">
    <div class="wrap activities-inner">
        <div class="section-kicker"><span>BEYOND THE PROJECTS ✦</span><span>ACTIVITIES &amp; MILESTONES</span></div>
        <div class="activities-heading"><p class="eyebrow">LEARNING, PARTICIPATING, CONNECTING</p><h2>Activities <em>&amp; experiences.</em></h2></div>
        <?php if (!$activityRows): ?><p class="empty">Activities and milestones will appear here when added in the admin dashboard.</p><?php else: ?>
        <div class="activity-timeline">
            <?php foreach ($activityRows as $a): ?>
            <article class="activity-entry">
                <time datetime="<?= e($a['activity_date']) ?>"><?= e(date('M d, Y', strtotime($a['activity_date']))) ?></time>
                <div class="activity-entry-main"><h3><?= e($a['title']) ?></h3><a href="<?= e($a['activity_url']) ?>" class="activity-link">VIEW ACTIVITY <span aria-hidden="true">↗</span></a></div>
            </article>
            <?php endforeach; ?>
        </div><?php endif; ?>
    </div>
</section>

<section class="split-section" id="process">
    <div class="wrap split-grid">
        <div class="process-panel">
            <h2>My Process <span>✦</span></h2>
            <ol class="process-list">
                <li><b>01</b><div><strong>DISCOVER</strong><p>Understand the goals, audience, and purpose.</p></div></li>
                <li><b>02</b><div><strong>DEFINE</strong><p>Shape the direction and plan the experience.</p></div></li>
                <li><b>03</b><div><strong>DESIGN</strong><p>Build a thoughtful visual and functional approach.</p></div></li>
                <li><b>04</b><div><strong>DEVELOP</strong><p>Turn ideas into a responsive working product.</p></div></li>
                <li><b>05</b><div><strong>DELIVER</strong><p>Refine, test, and prepare the final result.</p></div></li>
            </ol>
        </div>
        <div class="tools-panel" id="skills">
            <h2>Tools & Skills <span>✦</span></h2>
            <?php if (!$grouped): ?><p class="empty">Add your skills in the admin dashboard to show them here.</p><?php else: ?>
            <div class="tool-groups">
                <?php foreach ($grouped as $cat => $list): ?>
                <div class="tool-group">
                    <span class="tool-symbol" aria-hidden="true">✳</span>
                    <div class="tool-group-content">
                        <strong><?= e($cat) ?></strong>
                        <div class="skill-list">
                            <?php foreach ($list as $s): $percent = max(0, min(100, (int)$s['proficiency'])); ?>
                            <div class="skill-item">
                                <div class="skill-item-heading"><span><?= e($s['skill_name']) ?></span><span class="skill-percent"><?= $percent ?>%</span></div>
                                <div class="skill-progress" role="progressbar" aria-label="<?= e($s['skill_name']) ?> proficiency" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $percent ?>"><span style="width: <?= $percent ?>%"></span></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div><?php endif; ?>
            <p class="more-tools">& MORE THINGS I LOVE LEARNING</p>
        </div>
    </div>
</section>

<section class="journey-section" id="experience">
    <div class="wrap journey-inner">
        <div><p class="eyebrow">THE PATH SO FAR</p><h2>Learning, building<br><em>and growing.</em></h2></div>
        <div class="journey-list">
            <?php if (!$experienceRows): ?><p class="empty">Your education and experience will appear here.</p><?php endif; ?>
            <?php foreach ($experienceRows as $x): ?>
            <article class="journey-entry"><span class="journey-type"><?= e($x['entry_type']) ?></span><div><h3><?= e($x['title']) ?></h3><p class="meta"><?= e($x['organization']) ?> · <?= e(date('M Y', strtotime($x['start_date']))) ?> – <?= $x['end_date'] ? e(date('M Y', strtotime($x['end_date']))) : 'Present' ?></p><?php if ($x['description']): ?><p><?= nl2br(e($x['description'])) ?></p><?php endif; ?></div></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="contact-section" id="contact">
    <div class="wrap contact-grid">
        <div class="contact-title"><p class="eyebrow">HAVE A GOOD IDEA?</p><h2>LET'S CREATE<br>SOMETHING</h2><em>Amazing.</em></div>
        <div class="contact-copy"><h3>I'M CURRENTLY OPEN<br>FOR NEW OPPORTUNITIES</h3><p>Let's build something meaningful, useful, and beautifully considered.</p><a class="availability" href="mailto:<?= e($me['email']) ?>">SEND ME A MESSAGE <span>✦</span></a></div>
        <div class="contact-details"><p>✉ &nbsp; <a href="mailto:<?= e($me['email']) ?>"><?= e($me['email']) ?></a></p><?php if ($me['phone']): ?><p>⌕ &nbsp; <?= e($me['phone']) ?></p><?php endif; ?><p>◎ &nbsp; <?= e($me['location'] ?: 'ANY CITY, ANYWHERE') ?></p></div>
        <div class="contact-photo"><?php if ($profileImage): ?><img src="<?= e($profileImage) ?>?v=<?= (int)@filemtime(__DIR__ . '/' . $profileImage) ?>" alt="<?= e($me['full_name']) ?>"><?php else: ?><span>YOUR<br>PHOTO</span><?php endif; ?></div>
    </div>
</section>
<footer class="site-foot"><div class="wrap"><span>THANK YOU FOR VISITING ✦</span><a href="admin/login.php">ADMIN</a><span>&copy; <?= date('Y') ?> <?= e($me['full_name']) ?></span></div></footer>

<script>
(() => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion) return;

    const revealTargets = document.querySelectorAll(
        '.section-kicker, .project-card, .process-panel, .tools-panel, .tool-group, .journey-inner > div, .journey-entry, .activity-entry, .activities-heading, .contact-title, .contact-copy, .contact-details, .contact-photo'
    );
    revealTargets.forEach((element, index) => {
        element.classList.add('reveal');
        element.style.setProperty('--reveal-delay', `${(index % 3) * 90}ms`);
    });

    document.documentElement.classList.add('motion-ready');
    if (!('IntersectionObserver' in window)) {
        revealTargets.forEach(element => element.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                currentObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });

    revealTargets.forEach(element => observer.observe(element));
})();
</script>

<script>
(() => {
    const targets = document.querySelectorAll(
        '.projects-section .section-kicker, .project-card, .process-panel, .tools-panel, .journey-inner > div, .journey-entry, .activity-entry, .activities-heading, .contact-grid > *'
    );
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.body.classList.add('motion-ready');
    targets.forEach((item, index) => {
        item.classList.add('reveal-on-scroll');
        item.style.transitionDelay = `${(index % 4) * 85}ms`;
    });
    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                currentObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });
    targets.forEach(item => observer.observe(item));
})();
</script>
</body>
</html>
