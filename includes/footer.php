<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-col">
            <p class="footer-label">Navigation</p>
            <nav>
                <a href="<?php echo BASE; ?>/">Home</a>
                <a href="<?php echo BASE; ?>/projects">Projects</a>
                <a href="<?php echo BASE; ?>/about">About</a>
                <a href="<?php echo BASE; ?>/contact">Contact</a>
            </nav>
        </div>
        <div class="footer-col footer-center">
            <p class="footer-label">Social</p>
            <div class="footer-social">

                <a href="mailto:<?php echo htmlspecialchars(setting('email')); ?>" class="footer-social-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    Email
                </a>

                <a href="https://www.instagram.com/victech.dev/" target="_blank" rel="noopener noreferrer" class="footer-social-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                    </svg>
                    Instagram
                </a>
                <a href="https://www.linkedin.com/in/victor-akhabue-4bb23643a" target="_blank" rel="noopener noreferrer" class="footer-social-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
                        <rect x="2" y="9" width="4" height="12"/>
                        <circle cx="4" cy="4" r="2"/>
                    </svg>
                    LinkedIn
                </a>
                
                <?php if (resume_url() !== ''): ?>
                <a href="<?php echo resume_url(); ?>" target="_blank" rel="noopener noreferrer" class="footer-social-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    Resume
                </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="footer-col footer-right">
            <p class="footer-label">Contact</p>
            <div class="footer-contact">
                <a href="mailto:<?php echo htmlspecialchars(setting('email')); ?>"><?php echo htmlspecialchars(setting('email')); ?></a>
                <?php if (setting('phone') !== ''): ?><a href="tel:<?php echo htmlspecialchars(preg_replace('/[^+\d]/', '', setting('phone'))); ?>"><?php echo htmlspecialchars(setting('phone')); ?></a><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Akhabue E. Victor. All rights reserved.</p>
    </div>
</footer>

<script src="<?php echo asset('js/main.js'); ?>" defer></script>
</body>
</html>