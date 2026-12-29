<?php
$title = 'Projects — Akhabue E. Victor';
$meta_desc = 'Online shops, business websites and web apps by Akhabue E. Victor, built with PHP, MySQL and JavaScript.';
require_once __DIR__ . '/includes/helpers.php';
$projects = require __DIR__ . '/includes/projects-data.php';
include 'includes/header.php';
?>

<main>

    <section class="section">
        <div class="container">

            <div class="projects-page-intro fade-up">
                <p class="section-label">Work</p>
                <h1 class="section-title">All Projects</h1>
                <p>Online shops, business websites and web apps. Each one is marked as client work, made for a real business, or as a showcase project, made to show what I can build. Open any Live Preview and try it.</p>
            </div>

            <div class="projects-grid">
<?php foreach ($projects as $pid => $p): if (isset($p['listed']) && $p['listed'] === false) continue; ?>
<?php include __DIR__ . '/includes/project-card.php'; ?>
<?php endforeach; ?>
            </div>

        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>