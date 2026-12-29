<?php
$title    = 'About — Akhabue E. Victor';
$meta_desc = 'Learn more about Akhabue E. Victor, a fullstack web developer with expertise in PHP, MySQL, HTML, CSS, and JavaScript.';
include 'includes/header.php';
?>

<main>
    <section class="section">
        <div class="container">

            <p class="section-label fade-up">About Me</p>
            <h1 class="section-title fade-up">Akhabue E. Victor</h1>

            <div class="about-grid">

                <div class="fade-up">
                    <div class="about-photo">
                        <?php if (file_exists(__DIR__ . '/assets/images/victor.jpg')): ?>
                            <img src="<?php echo BASE; ?>/assets/images/victor.jpg" alt="Akhabue E. Victor">
                        <?php else: ?>
                            <span>Photo Placeholder</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="fade-up">
                    <p class="about-role">Freelance Fullstack Web Developer</p>

                    <div class="about-bio">
                        <p>
                            Hi, I'm Victor, a freelance fullstack web developer who enjoys turning ideas into working websites. I build online shops, business sites and web apps with PHP, MySQL and JavaScript, from the page people see to the database behind it.
                        </p>
                        <p>
                            My client work so far includes Ricky Wurldz Jewelries, an online jewelry store, Nikki Kitchen, a restaurant in Warri, and Airealent, a property agency in Abuja. The other projects on this site are showcase projects that I made to learn and to show what I can build.
                        </p>
                        <p>
                            When someone describes what they want, I listen and build that. If I have a better idea along the way, I ask first. I hold an HND in Computer Science and have completed full-stack web development training.
                        </p>
                    </div>

                    <p class="skills-label">Technical Skills</p>
                    <div class="skills-grid">
                        <span class="skill-item">HTML</span>
                        <span class="skill-item">CSS</span>
                        <span class="skill-item">JavaScript</span>
                        <span class="skill-item">PHP</span>
                        <span class="skill-item">MySQL</span>
                        <span class="skill-item">Responsive Design</span>
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>