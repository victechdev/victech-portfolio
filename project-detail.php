<?php
// BASE is detected automatically in includes/helpers.php.
require_once __DIR__ . '/includes/helpers.php';
$projects = require __DIR__ . '/includes/projects-data.php';

$id = htmlspecialchars(trim($_GET['id'] ?? ''));

if (!$id || !isset($projects[$id])) {
    header('Location: ' . BASE . '/projects');
    exit;
}

$p = $projects[$id];

$keys      = array_keys(array_filter($projects, function ($x) { return !(isset($x['listed']) && $x['listed'] === false); }));
$current   = array_search($id, $keys);
$prev_id   = ($current !== false && $current > 0) ? $keys[$current - 1] : null;
$next_id   = ($current !== false && $current < count($keys) - 1) ? $keys[$current + 1] : null;

$title     = $p['title'] . ' — Akhabue E. Victor';
$meta_desc = $p['overview'] ?? $p['desc'];

include 'includes/header.php';
?>

<main>
    <section class="section">
        <div class="container">

            <a href="<?php echo BASE; ?>/projects" class="detail-back fade-up">Back to Projects</a>

            <div class="detail-header fade-up">
                <p class="section-label"><?php echo htmlspecialchars($p['type']); ?></p>
                <h1 class="detail-title"><?php echo htmlspecialchars($p['title']); ?></h1>
            </div>

            <div class="detail-meta fade-up">
                <?php foreach (['client' => 'Client', 'role' => 'Role', 'year' => 'Year', 'duration' => 'Duration'] as $mk => $ml): ?>
                    <?php if (!empty($p[$mk])): ?>
                    <div class="detail-meta-item">
                        <p class="detail-meta-label"><?php echo $ml; ?></p>
                        <p class="detail-meta-value"><?php echo htmlspecialchars($p[$mk]); ?></p>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <?php $heroImg = img_tag($p['desktop'] ?? '', $p['title'], 1200, ['priority' => true]); ?>
            <?php if ($heroImg !== ''): ?>
            <div class="detail-hero fade-up">
                <?php echo $heroImg; ?>
            </div>
            <?php endif; ?>

            <div class="detail-body">

                <div class="detail-main">

                    <div class="detail-section fade-up">
                        <p class="section-label">Overview</p>
                        <h2 class="detail-section-title">Project Overview</h2>
                        <p><?php echo htmlspecialchars($p['overview'] ?? $p['desc']); ?></p>
                        <?php if (!empty($p['overview2'])): ?>
                            <p><?php echo htmlspecialchars($p['overview2']); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($p['features'])): ?>
                    <div class="detail-section fade-up">
                        <p class="section-label">Functionality</p>
                        <h2 class="detail-section-title">Key Features</h2>
                        <ul class="detail-features">
                            <?php foreach ($p['features'] as $f): ?>
                                <li><?php echo htmlspecialchars($f); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($p['gallery'])): ?>
                    <div class="detail-section fade-up">
                        <p class="section-label">Gallery</p>
                        <h2 class="detail-section-title">Project Gallery</h2>
                        <div class="detail-gallery">
                            <?php foreach ($p['gallery'] as $img): $g = img_tag($img, $p['title'] . ' Screenshot', 900); if ($g === '') continue; ?>
                                <div class="detail-gallery-item">
                                    <?php echo $g; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>

                <div class="detail-sidebar fade-up">

                    <div class="detail-sidebar-box">
                        <p class="detail-meta-label">Technologies Used</p>
                        <div class="project-tools" style="margin-top:1rem;">
                            <?php foreach ($p['tools'] as $tool): ?>
                                <span class="tool-tag"><?php echo htmlspecialchars($tool); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <?php if (!empty($p['live'])): ?>
                    <div class="detail-sidebar-box">
                        <p class="detail-meta-label">Live Project</p>
                        <a href="<?php echo htmlspecialchars(demo_url($p['live'])); ?>" target="_blank" rel="noopener noreferrer" class="btn-live" style="margin-top:1rem; display:inline-block;">View Live Site</a>
                    </div>
                    <?php endif; ?>

                    <div class="detail-sidebar-box">
                        <p class="detail-meta-label">Interested in similar work?</p>
                        <a href="<?php echo BASE; ?>/contact" class="btn-detail" style="margin-top:1rem; display:inline-block;">Get In Touch</a>
                    </div>

                </div>

            </div>

            <div class="detail-nav fade-up">
                <?php if ($prev_id): ?>
                    <a href="<?php echo BASE; ?>/project-detail?id=<?php echo htmlspecialchars($prev_id); ?>" class="detail-nav-link detail-nav-prev">
                        <span class="detail-nav-label">Previous Project</span>
                        <span class="detail-nav-title"><?php echo htmlspecialchars($projects[$prev_id]['title']); ?></span>
                    </a>
                <?php else: ?>
                    <span></span>
                <?php endif; ?>
                <?php if ($next_id): ?>
                    <a href="<?php echo BASE; ?>/project-detail?id=<?php echo htmlspecialchars($next_id); ?>" class="detail-nav-link detail-nav-next">
                        <span class="detail-nav-label">Next Project</span>
                        <span class="detail-nav-title"><?php echo htmlspecialchars($projects[$next_id]['title']); ?></span>
                    </a>
                <?php endif; ?>
            </div>

        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>