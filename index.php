<?php
$title    = 'Akhabue E. Victor — Fullstack Web Developer';
$meta_desc = 'Akhabue E. Victor builds online shops and web apps for businesses with PHP, MySQL and JavaScript. See live projects and get in touch.';
require_once __DIR__ . '/includes/helpers.php';
$projects = require __DIR__ . '/includes/projects-data.php';
include 'includes/header.php';
?>

<main>

    <!-- HERO -->
    <section class="hero">
        <!-- Moving dots (particle animation, see main.js) -->
        <canvas id="particleCanvas" aria-hidden="true"></canvas>

        <div class="hero-inner">
            <div class="hero-copy">
                <h1 class="hero-title hero-reveal">I build online shops and web apps that help businesses sell.</h1>
                <p class="hero-bio hero-reveal">
                    I'm Victor. I design and build websites with PHP, MySQL and JavaScript, from the page your customers see to the system behind it.
                </p>
                <div class="hero-actions hero-reveal">
                    <a href="<?php echo BASE; ?>/projects" class="hero-cta">View My Work</a>
                    <a href="<?php echo BASE; ?>/contact" class="hero-cta hero-cta-second">Contact Me</a>
                </div>
                <p class="hero-note hero-reveal">Available for freelance work, in Nigeria and worldwide</p>
            </div>

        </div>
    </section>

    <!-- FEATURED PROJECTS -->
    <section class="section home-projects-section">
        <div class="container">

            <div class="home-projects-header">
                <div>
                    <p class="section-label fade-up">Featured Work</p>
                    <h2 class="section-title fade-up">Selected Projects</h2>
                </div>
            </div>

            <div class="projects-grid">
<?php
$homeLimit = 6;   // how many featured projects the home page shows
$shown = 0;
foreach ($projects as $pid => $p):
    if (empty($p['featured'])) continue;
    if ($shown >= $homeLimit) break;
    $shown++;
    include __DIR__ . '/includes/project-card.php';
endforeach;
?>
            </div>

            <div class="home-projects-more fade-up" style="text-align:center;margin-top:3.5rem;">
                <a href="<?php echo BASE; ?>/projects" class="btn-detail">View All Projects</a>
            </div>
        </div>
    </section>

    <!-- GET IN TOUCH -->
    <section class="section cta-section">
        <div class="container">
            <div class="cta-inner fade-up">
                <p class="section-label">Get In Touch</p>
                <h2 class="cta-heading">Let's Work Together</h2>
                <p class="cta-desc">Open to local, remote, contract, freelance, and full-time opportunities. Whether you have a project or just want to connect, feel free to reach out!</p>
                <?php if (resume_url() !== ''): ?>
                <a href="<?php echo resume_url(); ?>" target="_blank" rel="noopener noreferrer" class="btn-detail">
                    Download Resume
                </a>
                <?php else: ?>
                <a href="<?php echo BASE; ?>/contact" class="btn-detail">Contact Me</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>