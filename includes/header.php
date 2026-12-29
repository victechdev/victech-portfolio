<?php
require_once __DIR__ . '/helpers.php';   // defines BASE automatically (no more editing it by hand)

$page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Akhabue E. Victor — Fullstack Web Developer'; ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_desc ?? 'Akhabue E. Victor builds online shops and web apps for businesses with PHP, MySQL and JavaScript.'); ?>">
    <meta name="google-site-verification" content="INoJuqNvzQHsA3RpQfRnYMYQKnQFqQRtP1cF6WZhgI0" />
<?php
    // Share card: the picture and text shown when the link is sent on WhatsApp, LinkedIn, X...
    $site    = 'https://victech.dev';
    $path    = $page === 'index' ? '/' : '/' . $page;
    if ($page === 'project-detail' && !empty($id)) $path .= '?id=' . rawurlencode($id);
    $shareTitle = htmlspecialchars($title ?? 'Akhabue E. Victor');
    $shareDesc  = htmlspecialchars($meta_desc ?? '');
?>
    <link rel="canonical" href="<?php echo $site . $path; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $site . $path; ?>">
    <meta property="og:title" content="<?php echo $shareTitle; ?>">
    <meta property="og:description" content="<?php echo $shareDesc; ?>">
    <meta property="og:image" content="<?php echo $site; ?>/assets/images/share.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/svg+xml" href="<?php echo BASE; ?>/assets/images/favicon.svg">
    <!-- Runs before the page paints: applies the saved theme (no white flash) and remembers
         whether the loader was already shown in this browser session. -->
    <script>
    (function () {
        var d = document.documentElement;
        d.classList.add('js');
        try {
            d.setAttribute('data-theme', localStorage.getItem('vt-theme') || 'light');
            if (sessionStorage.getItem('vt-seen')) d.classList.add('no-loader');
        } catch (e) {}
    })();
    </script>
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body class="page-<?php echo $page; ?>">

<?php if ($page === 'index'): ?>
<div id="loader">
    <div class="loader-content">
        <div class="loader-count"><span id="loader-number">0</span>%</div>
        <div class="loader-spinner"></div>
        <div class="loader-label">Loading</div>
    </div>
</div>
<?php endif; ?>

<!-- MOBILE DRAWER OVERLAY -->
<div class="drawer-overlay" id="drawerOverlay"></div>

<!-- MOBILE DRAWER -->
<nav class="nav-drawer" id="navDrawer">
    <ul class="drawer-links">
        <li><a href="<?php echo BASE; ?>/"        class="<?php echo $page === 'index'    ? 'active' : ''; ?>">Home</a></li>
        <li><a href="<?php echo BASE; ?>/projects" class="<?php echo $page === 'projects' ? 'active' : ''; ?>">Projects</a></li>
        <li><a href="<?php echo BASE; ?>/about"    class="<?php echo $page === 'about'    ? 'active' : ''; ?>">About</a></li>
        <li><a href="<?php echo BASE; ?>/contact"  class="<?php echo $page === 'contact'  ? 'active' : ''; ?>">Contact</a></li>
    </ul>
</nav>

<header class="site-header" id="site-header">
    <nav class="nav-inner">

        <!-- LOGO -->
        <a href="<?php echo BASE; ?>/" class="nav-logo">
            <img src="<?php echo BASE; ?>/assets/images/logo.svg" alt="VicTech" class="nav-logo-img">
            <span class="nav-logo-text"></span>
        </a>

        <!-- DESKTOP NAV LINKS -->
        <ul class="nav-links" id="navLinks">
            <li><a href="<?php echo BASE; ?>/"        class="<?php echo $page === 'index'    ? 'active' : ''; ?>">Home</a></li>
            <li><a href="<?php echo BASE; ?>/projects" class="<?php echo $page === 'projects' ? 'active' : ''; ?>">Projects</a></li>
            <li><a href="<?php echo BASE; ?>/about"    class="<?php echo $page === 'about'    ? 'active' : ''; ?>">About</a></li>
            <li><a href="<?php echo BASE; ?>/contact"  class="<?php echo $page === 'contact'  ? 'active' : ''; ?>">Contact</a></li>
        </ul>

        <!-- RIGHT SIDE: theme toggle + hamburger -->
        <div class="nav-right">
            <button class="theme-toggle" id="themeToggle" title="Toggle theme"></button>
            <button class="hamburger" id="hamburgerBtn" aria-label="Open menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

    </nav>
</header>