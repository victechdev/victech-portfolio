<?php
$title    = 'Contact — Akhabue E. Victor';
$meta_desc = 'Get in touch with Akhabue E. Victor for web development projects, collaborations, and freelance inquiries.';

$success = false;
$error   = false;
$errors  = [];

require_once __DIR__ . '/includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // One line of text: no line breaks, sensible length. (Escaping for HTML happens when we print, not here.)
    $line = function (string $key, int $max): string {
        $v = $_POST[$key] ?? '';
        return is_string($v) ? mb_substr(trim(preg_replace('/\s+/u', ' ', $v) ?? ''), 0, $max) : '';
    };

    $name     = $line('name', 100);
    $email    = filter_var($line('email', 200), FILTER_VALIDATE_EMAIL);
    $phone    = $line('phone', 40);
    $job_type = $line('job_type', 60);
    $nature   = $line('nature', 200);
    $message  = is_string($_POST['message'] ?? null) ? mb_substr(trim($_POST['message']), 0, 5000) : '';

    // Spam trap: people cannot see the "website" box, but spam robots fill it in.
    $isSpam   = !empty($_POST['website']);

    if (!$name)    $errors[] = 'Name is required.';
    if (!$email)   $errors[] = 'A valid email address is required.';
    if (!$message) $errors[] = 'Message is required.';

    if ($isSpam) {
        $success = true;   // look normal to the robot, but send nothing
    } elseif (empty($errors)) {
        $to      = setting('email');
        $subject = 'New Project Inquiry from ' . $name;
        $body    = "Name: {$name}\r\nEmail: {$email}\r\nPhone: {$phone}\r\nJob Type: {$job_type}\r\nProject Nature: {$nature}\r\n\r\nMessage:\r\n{$message}";
        $headers = "From: " . setting('mail_from') . "\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8";

        // -f sends it as victech.dev, so Gmail checks our own domain's records (SPF).
        if (@mail($to, $subject, $body, $headers, '-f' . setting('mail_from'))) {
            $success = true;
            $_POST   = [];     // empty the form after a message is sent
        } else {
            $error = true;
        }
    } else {
        $error = true;
    }
}

include 'includes/header.php';
?>

<main>
    <section class="section">
        <div class="container">

            <p class="section-label fade-up">Get In Touch</p>
            <h1 class="section-title fade-up">Let's Work Together</h1>

            <div class="contact-intro fade-up">
                <p>Open to local, remote, contract, freelance, and full-time opportunities. Whether you have a project brief or just want to start a conversation, fill in the form and I will get back to you promptly.</p>
            </div>

            <div class="contact-grid">

                <div class="fade-up">

                    <?php if ($success): ?>
                        <div class="alert alert-success">Your message has been sent. I will be in touch shortly.</div>
                    <?php endif; ?>

                    <?php if ($error && !empty($errors)): ?>
                        <div class="alert alert-error"><?php echo implode(' ', $errors); ?></div>
                    <?php elseif ($error): ?>
                        <div class="alert alert-error">Something went wrong. Please try again or email me directly.</div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo BASE; ?>/contact">

                        <!-- Spam trap, hidden from people -->
                        <div class="form-trap" aria-hidden="true">
                            <label for="website">Leave this empty</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" placeholder="Your full name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="your@email.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number (optional)</label>
                            <input type="tel" id="phone" name="phone" placeholder="+1 234 567 8900" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label for="job_type">Type of Job</label>
                            <select id="job_type" name="job_type">
                                <option value="" disabled <?php echo empty($_POST['job_type']) ? 'selected' : ''; ?>>Select a category</option>
                                <option value="Website Development" <?php echo (($_POST['job_type'] ?? '') === 'Website Development') ? 'selected' : ''; ?>>Website Development</option>
                                <option value="Web Application"     <?php echo (($_POST['job_type'] ?? '') === 'Web Application')     ? 'selected' : ''; ?>>Web Application</option>
                                <option value="E-Commerce Platform" <?php echo (($_POST['job_type'] ?? '') === 'E-Commerce Platform') ? 'selected' : ''; ?>>E-Commerce Platform</option>
                                <option value="Management System"   <?php echo (($_POST['job_type'] ?? '') === 'Management System')   ? 'selected' : ''; ?>>Management System</option>
                                <option value="Website Redesign"    <?php echo (($_POST['job_type'] ?? '') === 'Website Redesign')    ? 'selected' : ''; ?>>Website Redesign</option>
                                <option value="Other"               <?php echo (($_POST['job_type'] ?? '') === 'Other')               ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="nature">Nature of the Project</label>
                            <input type="text" id="nature" name="nature" placeholder="Brief description of what you need" value="<?php echo htmlspecialchars($_POST['nature'] ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" placeholder="Tell me more about your project, timeline, and budget." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>

                        <button type="submit" class="btn-submit">Send Message</button>

                    </form>
                </div>

                <div class="fade-up">

                    <div class="contact-info-item">
                        <p class="contact-info-label">Email</p>
                        <a href="mailto:<?php echo htmlspecialchars(setting('email')); ?>" class="contact-info-value"><?php echo htmlspecialchars(setting('email')); ?></a>
                    </div>

                    <?php if (setting('phone') !== ''): ?>
                    <div class="contact-info-item">
                        <p class="contact-info-label">Phone</p>
                        <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^+\d]/', '', setting('phone'))); ?>" class="contact-info-value"><?php echo htmlspecialchars(setting('phone')); ?></a>
                    </div>
                    <?php endif; ?>

                    <div class="contact-info-item">
                        <p class="contact-info-label">Location</p>
                        <span class="contact-info-value">Nigeria — Available Worldwide</span>
                    </div>

                    <div class="contact-info-item">
                        <p class="contact-info-label">Social</p>
                        <div class="contact-social">
                            <a href="https://www.instagram.com/victech.dev/" target="_blank" rel="noopener noreferrer" class="contact-info-value">Instagram</a>
                            <a href="https://www.linkedin.com/in/victor-akhabue-4bb23643a" target="_blank" rel="noopener noreferrer" class="contact-info-value">LinkedIn</a>
                        </div>
                    </div>

                    <?php if (resume_url() !== ''): ?>
                    <div class="contact-info-item">
                        <p class="contact-info-label">Resume</p>
                        <a href="<?php echo resume_url(); ?>" target="_blank" rel="noopener noreferrer" class="contact-info-value">Download Resume</a>
                    </div>
                    <?php endif; ?>

                </div>

            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
