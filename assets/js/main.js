
/* ============================================
   VICTECH.DEV — MAIN JAVASCRIPT
   Author: Akhabue E. Victor
============================================ */

(function () {

    var html = document.documentElement;
    var toggle = document.getElementById('themeToggle');


    /* ============================================
       SUN / MOON ICONS
    ============================================ */

    var sunIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>';

    var moonIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';


    /* ============================================
       THEME TOGGLE
    ============================================ */

    var savedTheme = 'light';

    try {
        savedTheme = localStorage.getItem('vt-theme') || 'light';
    } catch (e) {}

    function applyTheme(theme) {

        html.setAttribute('data-theme', theme);

        if (toggle) {
            toggle.innerHTML = theme === 'dark' ? sunIcon : moonIcon;

            toggle.setAttribute(
                'title',
                theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode'
            );
        }

        if (window._vtParticleTheme) {
            window._vtParticleTheme(theme);
        }
    }

    applyTheme(savedTheme);

    if (toggle) {

        toggle.addEventListener('click', function () {

            var current = html.getAttribute('data-theme');
            var next = current === 'dark' ? 'light' : 'dark';

            applyTheme(next);

            try {
                localStorage.setItem('vt-theme', next);
            } catch (e) {}

        });

    }


    /* ============================================
       MOBILE NAVIGATION DRAWER
    ============================================ */

    var hamburger = document.getElementById('hamburgerBtn');
    var navDrawer = document.getElementById('navDrawer');
    var drawerOverlay = document.getElementById('drawerOverlay');

    function openDrawer() {

        if (!navDrawer) return;

        navDrawer.classList.add('open');

        if (drawerOverlay) {
            drawerOverlay.classList.add('open');
        }

        document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {

        if (!navDrawer) return;

        navDrawer.classList.remove('open');

        if (drawerOverlay) {
            drawerOverlay.classList.remove('open');
        }

        document.body.style.overflow = '';
    }

    if (hamburger && navDrawer) {

        hamburger.addEventListener('click', function () {

            if (navDrawer.classList.contains('open')) {
                closeDrawer();
            } else {
                openDrawer();
            }

        });

    }

    if (drawerOverlay) {
        drawerOverlay.addEventListener('click', closeDrawer);
    }

    if (navDrawer) {

        var drawerLinks = navDrawer.querySelectorAll('a');

        for (var i = 0; i < drawerLinks.length; i++) {
            drawerLinks[i].addEventListener('click', closeDrawer);
        }

    }

    document.addEventListener('keydown', function (e) {

        if (e.key === 'Escape') {
            closeDrawer();
        }

    });


    /* ============================================
       PAGE LOADER
    ============================================ */

    var loader = document.getElementById('loader');
    var loaderNumber = document.getElementById('loader-number');
    var skipLoader = html.classList.contains('no-loader');

    if (loader && loaderNumber && !skipLoader) {

        try {
            sessionStorage.setItem('vt-seen', '1');
        } catch (e) {}

        var count = 0;
        var steps = 30;
        var increment = 100 / steps;
        var intervalTime = 600 / steps;

        var timer = setInterval(function () {

            count += increment;

            if (count >= 100) {

                count = 100;

                clearInterval(timer);

                loaderNumber.textContent = '100';

                setTimeout(function () {

                    loader.classList.add('done');

                    revealHero();
                    initParticles();

                    setTimeout(function () {
                        loader.style.display = 'none';
                    }, 450);

                }, 150);

            } else {

                loaderNumber.textContent = Math.floor(count);

            }

        }, intervalTime);

    } else {

        if (loader) {
            loader.style.display = 'none';
        }

        revealHero();
        initParticles();

    }


    /* ============================================
       HERO CONTENT REVEAL
    ============================================ */

    function revealHero() {

        var items = document.querySelectorAll('.hero-reveal');

        for (var i = 0; i < items.length; i++) {

            (function (el, index) {

                setTimeout(function () {
                    el.classList.add('revealed');
                }, index * 170);

            })(items[i], i);

        }

    }


    /* ============================================
       HERO PARTICLE ANIMATION
    ============================================ */

    function initParticles() {

        var canvas = document.getElementById('particleCanvas');
        var hero = document.querySelector('.hero');

        if (!canvas || !hero) return;

        var ctx = canvas.getContext('2d');

        if (!ctx) return;

        var particlesArray = [];
        var mouse = {
            x: -9999,
            y: -9999
        };

        var theme = html.getAttribute('data-theme') || 'light';

        var dotColor = theme === 'dark' ? '#DDDDD8' : '#111111';

        var lineColor = theme === 'dark'
            ? 'rgba(220,220,216,'
            : 'rgba(17,17,17,';

        var particleDistance = 4761;
        var mouseDistance = 18000;

        var animationFrame;
        var resizeObserver;


        /* RESIZE CANVAS TO HERO */

        function resize() {

            var rect = hero.getBoundingClientRect();
            var dpr = Math.min(window.devicePixelRatio || 1, 2);

            canvas.width = Math.floor(rect.width * dpr);
            canvas.height = Math.floor(rect.height * dpr);

            canvas.style.width = rect.width + 'px';
            canvas.style.height = rect.height + 'px';

            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            createParticles();

        }


        /* PARTICLE OBJECT */

        function Particle() {

            this.x = Math.random() * hero.clientWidth;
            this.y = Math.random() * hero.clientHeight;

            this.vx = (Math.random() - 0.5) * 0.4;
            this.vy = (Math.random() - 0.5) * 0.4;

            this.size = 2;

        }


        /* PARTICLE MOVEMENT */

        Particle.prototype.move = function () {

            var dx = this.x - mouse.x;
            var dy = this.y - mouse.y;

            var distance = Math.sqrt(dx * dx + dy * dy);

            if (distance < 120 && distance > 0) {

                var force = (120 - distance) / 120;

                this.x += (dx / distance) * force * 3;
                this.y += (dy / distance) * force * 3;

            }

            this.x += this.vx;
            this.y += this.vy;

            if (this.x < 0 || this.x > hero.clientWidth) {
                this.vx *= -1;
            }

            if (this.y < 0 || this.y > hero.clientHeight) {
                this.vy *= -1;
            }

        };


        /* DRAW PARTICLES */

        Particle.prototype.draw = function () {

            ctx.fillStyle = dotColor;

            ctx.beginPath();

            ctx.arc(
                this.x,
                this.y,
                this.size,
                0,
                Math.PI * 2
            );

            ctx.fill();

        };


        /* CREATE PARTICLES */

        function createParticles() {

            particlesArray = [];

            var count = Math.min(
                100,
                Math.max(45, Math.floor(hero.clientWidth / 14))
            );

            for (var i = 0; i < count; i++) {
                particlesArray.push(new Particle());
            }

        }


        /* CONNECT PARTICLES */

        function connectParticles() {

            for (var a = 0; a < particlesArray.length; a++) {

                for (var b = a + 1; b < particlesArray.length; b++) {

                    var dx = particlesArray[a].x - particlesArray[b].x;
                    var dy = particlesArray[a].y - particlesArray[b].y;

                    var distance = dx * dx + dy * dy;

                    if (distance < particleDistance) {

                        var alpha = 1 - distance / particleDistance;

                        ctx.strokeStyle = lineColor + (alpha * 0.4) + ')';
                        ctx.lineWidth = 1;

                        ctx.beginPath();

                        ctx.moveTo(
                            particlesArray[a].x,
                            particlesArray[a].y
                        );

                        ctx.lineTo(
                            particlesArray[b].x,
                            particlesArray[b].y
                        );

                        ctx.stroke();

                    }

                }


                /* CONNECT PARTICLES TO MOUSE */

                var mdx = particlesArray[a].x - mouse.x;
                var mdy = particlesArray[a].y - mouse.y;

                var mouseDist = mdx * mdx + mdy * mdy;

                if (mouseDist < mouseDistance) {

                    var mouseAlpha = 1 - mouseDist / mouseDistance;

                    ctx.strokeStyle = lineColor + (mouseAlpha * 0.6) + ')';
                    ctx.lineWidth = 1;

                    ctx.beginPath();

                    ctx.moveTo(
                        particlesArray[a].x,
                        particlesArray[a].y
                    );

                    ctx.lineTo(mouse.x, mouse.y);

                    ctx.stroke();

                }

            }

        }


        /* ANIMATION LOOP */

        function animate() {

            ctx.clearRect(
                0,
                0,
                hero.clientWidth,
                hero.clientHeight
            );

            for (var i = 0; i < particlesArray.length; i++) {

                particlesArray[i].move();
                particlesArray[i].draw();

            }

            connectParticles();

            animationFrame = requestAnimationFrame(animate);

        }


        /* MOUSE INTERACTION — HERO ONLY */

        hero.addEventListener('mousemove', function (e) {

            var rect = hero.getBoundingClientRect();

            mouse.x = e.clientX - rect.left;
            mouse.y = e.clientY - rect.top;

        });

        hero.addEventListener('mouseleave', function () {

            mouse.x = -9999;
            mouse.y = -9999;

        });


        /* THEME UPDATE */

        window._vtParticleTheme = function (newTheme) {

            dotColor = newTheme === 'dark' ? '#DDDDD8' : '#111111';

            lineColor = newTheme === 'dark'
                ? 'rgba(220,220,216,'
                : 'rgba(17,17,17,';

        };


        /* INITIALIZE */

        resize();

        if (window.ResizeObserver) {

            resizeObserver = new ResizeObserver(function () {
                resize();
            });

            resizeObserver.observe(hero);

        } else {

            window.addEventListener('resize', resize);

        }

        if (animationFrame) {
            cancelAnimationFrame(animationFrame);
        }

        animate();

    }


    /* ============================================
       SCROLL FADE UP
    ============================================ */

    var fadeEls = document.querySelectorAll('.fade-up');

    if (fadeEls.length > 0 && 'IntersectionObserver' in window) {

        var observer = new IntersectionObserver(function (entries) {

            for (var i = 0; i < entries.length; i++) {

                if (entries[i].isIntersecting) {

                    entries[i].target.classList.add('visible');

                    observer.unobserve(entries[i].target);

                }

            }

        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -40px 0px'
        });

        for (var i = 0; i < fadeEls.length; i++) {
            observer.observe(fadeEls[i]);
        }

    } else {

        for (var i = 0; i < fadeEls.length; i++) {
            fadeEls[i].classList.add('visible');
        }

    }


    /* ============================================
       HEADER SCROLL SHADOW
    ============================================ */

    var header = document.getElementById('site-header');

    if (header) {

        window.addEventListener('scroll', function () {

            header.classList.toggle(
                'scrolled',
                window.scrollY > 10
            );

        }, {
            passive: true
        });

    }

})();
