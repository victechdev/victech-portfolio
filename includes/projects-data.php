<?php
/*
 * ALL YOUR PROJECTS — ONE PLACE.
 * The home page, the Projects page and every project detail page read from this list.
 *
 * TO ADD A PROJECT:
 *   1. Upload the screenshots to assets/images/ (full size is fine, thumbnails are automatic).
 *   2. Copy any entry below, paste it where you want it to appear, change the details.
 *
 * Fields
 *   desktop / mobile : image FILE NAMES only (no folders), or '' if there is none yet
 *   gallery          : list of image file names for the detail page
 *   live             : path of the live project starting with '/', or '' for none
 *   featured         : true = also shown on the home page
 *   listed           : false = reachable by link but hidden from the lists
 *   desc             : short text on the cards
 *   overview...      : longer text on the detail page (optional; desc is used if missing)
 *   client_work      : true = made for a real client, leave it out for a showcase project
 *   client, role, duration, overview, overview2, features, gallery : all optional
 */
return [


    'selah' => [
        'title'     => 'SELAH Streetwear',
        'desc'      => 'A showcase shop for a Christian streetwear brand idea, where models wearing the tees stand in a turning 3D ring and shoppers build a look, pick sizes and fill a bag.',
        'type'      => 'Frontend',
        'year'      => '2026',
        'tools'     => ['HTML', 'CSS', 'JavaScript', 'GSAP', 'Three.js'],
        'desktop'   => 'selah-desktop.jpg',
        'mobile'    => 'selah-mobile.jpg',
        'live'      => '/selah/index.html',
        'featured'  => true,
        'client'    => 'Personal Project',
        'role'      => 'Frontend Developer',
        'gallery'   => ['selah-gallery1.jpg', 'selah-gallery2.jpg', 'selah-gallery3.jpg', 'selah-gallery4.jpg', 'selah-gallery5.jpg', 'selah-gallery6.jpg'],
        'overview'  => 'SELAH is a showcase shop website for a Christian streetwear brand idea with 17 scripture tee designs. Instead of a normal product grid, eight models stand in a turning 3D ring. Bring one forward and a side panel shows the tees in that look, with sizes and an add-to-bag button for one tee or the full look.',
        'overview2' => 'The site is plain HTML, CSS and JavaScript with no build step, using GSAP for the motion and Three.js for the particle background. The shop is designed to take orders by direct message, so the bag turns into a ready-to-paste order. The Live Preview is a demo: orders are copied but never sent, and the social links are switched off.',
        'features'  => [
            '3D ring of eight models that turns by click, drag, swipe or arrow keys, with depth blur and floor reflections',
            'Shop-the-look panel that changes with the model in front',
            'Shopping bag that is saved in the browser, with size, fit and quantity controls',
            'Product window with colour, print side, fit, size and live price for 17 designs',
            'Order by message: the full order is written out and copied for the customer',
            'Three.js particle background that changes shape as the page scrolls',
            'Lookbook, size guide and scroll animations with GSAP ScrollTrigger',
            'Mobile-first touch controls, keyboard support and a reduced-motion mode',
        ],
    ],

    'tg-muller' => [
        'title'     => 'Tg-Muller Game World',
        'desc'      => 'A showcase video game and console store, with platform shop pages, product galleries, cart, wishlist, customer accounts, Stripe test-mode checkout, trade-in requests and a private admin panel.',
        'type'      => 'Full Stack',
        'year'      => '2026',
        'tools'     => ['PHP', 'MySQL', 'JavaScript', 'Stripe'],
        'desktop'   => 'tgm-desktop.JPG',
        'mobile'    => 'tgm-mobile.JPG',
        'live'      => '/tgmuller/',
        'featured'  => true,
        'client'    => 'Personal Project',
        'role'      => 'Fullstack Developer',
        'gallery'   => ['tgm-gallery1.JPG', 'tgm-gallery2.JPG', 'tgm-gallery3.JPG', 'tgm-gallery4.JPG', 'tgm-gallery5.JPG', 'tgm-gallery6.JPG'],
        'overview'  => 'Tg-Muller Game World is a showcase e-commerce website for a video game and console shop. Shoppers browse PlayStation, Xbox, Nintendo, PC gear, gift cards and pre-owned items, save favourites to a wishlist, fill a cart and pay by card. The store was built from scratch in PHP and MySQL with a vanilla JavaScript front end and a black-and-white, PlayStation-style design with a light and dark theme.',
        'overview2' => 'A shop owner can run everything from a private admin panel: adding and editing products, uploading pictures that are checked and optimised automatically, and moving orders, support tickets and trade-in requests through their stages. The Live Preview is a demo store: payments run in Stripe test mode so no real money moves, no emails are sent, and the admin panel is shown through screenshots with sample data.',
        'features'  => [
            'Shop pages for every platform and category, with stock, pre-order and discount badges',
            'Product pages with a multi-picture gallery, quantity selector and related items',
            'Shopping cart and wishlist, with delivery choices of standard, express or pickup',
            'Customer accounts with registration, login, password reset, profile and order history',
            'Card checkout with Stripe in test mode and server-side payment verification',
            'Order tracking page, support tickets, and trade-in requests to sell or swap old games',
            'Admin panel with a dashboard, order status updates, product add, edit and delete, and customer and ticket lists',
            'Safe picture upload: file type and size checks, automatic resizing to WebP, up to six pictures per product',
            'Security: prepared statements, CSRF protection, hashed passwords, login lockout, rate limits, spam traps and strict security headers',
            'Light and dark theme and a mobile-first responsive layout',
        ],
    ],

    'ricky-wurldz' => [
        'title'     => 'Ricky Wurldz Jewelries',
        'desc'      => 'A full online jewelry store for a Nigerian brand, with product categories, search, cart, wishlist, customer accounts, Paystack checkout and an admin panel for managing products and orders.',
        'type'      => 'Full Stack',
        'year'      => '2026',
        'tools'     => ['PHP', 'MySQL', 'JavaScript', 'CSS'],
        'desktop'   => 'rwj-desktop.jpg',
        'mobile'    => 'rwj-mobile.jpg',
        'live'      => '/ricky_wurldz/',
        'featured'  => true,
        'client'    => 'Ricky Wurldz Jewelries',
        'client_work' => true,
        'role'      => 'Fullstack Developer',
        'gallery'   => ['rwj-gallery1.jpg', 'rwj-gallery2.jpg', 'rwj-gallery3.jpg', 'rwj-gallery4.jpg', 'rwj-gallery5.jpg', 'rwj-gallery7.jpg'],
        'overview'  => 'Ricky Wurldz Jewelries is an e-commerce website for a Nigerian jewelry brand. Customers browse rings, necklaces, bracelets, earrings, sets, wristwatches and organisers, save favourites to a wishlist, fill a cart and pay online with Paystack. The store was built from scratch in PHP and MySQL with a vanilla JavaScript front end and a dark, gold-accented design that matches the brand.',
        'overview2' => 'The owner manages the shop through a private admin panel: adding and editing products with image upload, marking items as featured or hidden, and moving orders through pending, processing, shipped and delivered. The Live Preview is a demo copy: ordering and payments are switched off, no emails are sent, and the admin panel is not online. The admin screenshots in the gallery use sample data.',
        'features'  => [
            'Product catalogue with categories, search and a featured collection on the home page',
            'Product pages with stock levels, quantity selector and a WhatsApp enquiry button',
            'Shopping cart and wishlist for logged-in customers',
            'Customer accounts with registration, login, password reset and order history',
            'Checkout with Paystack payment and a verified payment flow',
            'Order and payment confirmation emails to customer and owner',
            'Admin panel with dashboard stats, product add, edit and delete, and order status updates',
            'Image upload handling for product photos',
            'Security: CSRF protection, hashed passwords, login lockout after failed attempts and strict security headers',
            'Size and material guide, plus a mobile-first responsive layout',
        ],
    ],

    'nikki-kitchen' => [
        'title'     => 'Nikki Kitchen',
        'desc'      => 'A restaurant website for an authentic Nigerian food brand in Warri — featuring a full menu, image gallery, and online order inquiry system.',
        'type'      => 'Full Stack',
        'year'      => '2024',
        'tools'     => ['PHP', 'HTML', 'JavaScript', 'CSS'],
        'desktop'   => 'nikki-kitchen-desktop.jpg',
        'mobile'    => 'nikki-kitchen-mobile.jpg',
        'live'      => '/nikki-kitchen/index.html',
        'featured'  => true,
        'client'    => 'Nikki Kitchen — Warri, Nigeria',
        'client_work' => true,
        'role'      => 'Fullstack Developer',
        'duration'  => '3 Weeks',
        'gallery'   => ['nikki-recipes3.jpg', 'nikki-recipes.jpg', 'nikki-recipes1.jpg'],
        'overview'  => 'Nikki Kitchen is a restaurant website built for an authentic Nigerian food brand based in Warri, Delta State. The brief was to create a clean, appetising online presence that reflects the warmth and quality of the brand while making it easy for customers to browse the menu and place inquiries online. The site was built from scratch with a mobile-first approach, ensuring it performs well on every device.',
        'overview2' => 'The project required careful attention to visual presentation — food photography needed to be displayed in a way that drives appetite appeal, and the ordering flow needed to be simple enough for customers of all technical levels to use without confusion.',
        'features'  => [
            'Full menu display with categories and item descriptions',
            'Online order inquiry form with email notification',
            'Mobile-first responsive design across all screen sizes',
            'Image gallery showcasing meals and brand identity',
            'Contact section with location and social media links',
            'Admin-friendly structure for easy content updates',
        ],
    ],

    'airealent' => [
        'title'     => 'Airealent Real Estate',
        'desc'      => 'A premium real estate platform for an Abuja property agency — featuring listings, photo galleries, WhatsApp contact, and full local SEO optimization.',
        'type'      => 'Full Stack',
        'year'      => '2025',
        'tools'     => ['PHP', 'JavaScript', 'CSS'],
        'desktop'   => 'airealent-desktop.jpg',
        'mobile'    => 'airealent-mobile.jpg',
        'live'      => '/airealent',
        'featured'  => true,
        'client'    => 'Airealent — Abuja, Nigeria',
        'client_work' => true,
        'role'      => 'Fullstack Developer',
        'duration'  => '4 Weeks',
        'gallery'   => ['airealent-gallery1.jpg', 'airealent-gallery2.jpg', 'airealent-gallery3.jpg', 'airealent-gallery4.jpg'],
        'overview'  => 'Airealent is a premium real estate website built for a property agency based in Abuja, Nigeria. The platform connects serious buyers, sellers, and renters with verified properties across Abuja\'s most sought-after neighborhoods — from Maitama and Asokoro to Gwarinpa and Jabi. The site was built with international clients in mind, combining a mature and professional design with strong local SEO targeting Abuja property searches.',
        'overview2' => 'The project involved building a complete multi-page property platform from scratch — including a dynamic listings page with live filtering by location, type, and status, individual property detail pages with a full photo gallery, WhatsApp contact integration, a Schedule a Tour form, and a contact page with direct email delivery. Every page was optimized for search engines with Abuja-specific keywords baked naturally into the content, meta tags, and page structure.',
        'features'  => [
            'Full property listings page with live PHP filter by location, type and status',
            'Individual property detail pages with photo gallery and thumbnail switcher',
            'WhatsApp one-click contact button pre-filled with property name',
            'Schedule a Tour form with date picker and time selection',
            'Enquiry form with direct email delivery via PHP mail()',
            'Hero section with full background image and dark overlay',
            'Animated stat counters counting up on scroll',
            'Mobile-first responsive design across all screen sizes',
            'Local SEO optimization targeting Abuja real estate searches',
            'Clean URLs via .htaccess rewrite rules',
            'Dark footer with four-column layout',
            'Previous and Next property navigation',
        ],
    ],

    'velora-fitness' => [
        'title'     => 'VELORA Fitness',
        'desc'      => 'A showcase gym website featuring membership plans, class schedules, trainer profiles, and interactive fitness calculators, built with a modern, global brand identity.',
        'type'      => 'Full Stack',
        'year'      => '2026',
        'tools'     => ['PHP', 'HTML', 'JavaScript', 'CSS'],
        'desktop'   => 'velora-desktop.jpg',
        'mobile'    => 'velora-mobile.jpg',
        'live'      => '/velora-fitness/index.php',
        'featured'  => true,
        'client'    => 'Personal Project',
        'role'      => 'Fullstack Developer',
        'duration'  => 'Under 1 Week',
        'gallery'   => ['velora-gallery1.jpg', 'velora-gallery2.jpg', 'velora-gallery3.jpg', 'velora-gallery4.jpg', 'velora-gallery6.jpg', 'velora-gallery5.jpg'],
        'overview'  => 'VELORA Fitness is a showcase gym website built to feel like an international brand rather than a local business. The goal was a modern, minimal look communicating premium quality, global reach, and energetic professionalism — expressed through large typography, generous whitespace, and a disciplined blue-and-charcoal color system.',
        'overview2' => 'The project was structured around a reusable PHP include architecture and a three-file CSS system (base variables, mobile-first layout, desktop overrides), built so the same foundation could be reused across future projects with only color and typography changing.',
        'features'  => [
            'Responsive homepage with 12 sections, including an animated hero and a continuously scrolling testimonials marquee',
            '6 fully built inner pages: About, Membership, Classes, Trainers, Facilities, and Contact',
            '4 interactive JavaScript fitness calculators: BMI, daily calorie needs, 1-rep max, and calories burned',
            'Searchable fruit and vegetable calorie lookup table',
            'Accessible navigation with a right-side mobile drawer, focus-trapping, and full keyboard support',
            'Mobile-first responsive design with a dedicated breakpoint architecture',
        ],
    ],

    'skyline-travel' => [
        'title'     => 'Skyline Travel Platform',
        'desc'      => 'A multilingual flight, hotel, airport transfer and vacation booking platform with search, filters, checkout and a manage-booking lookup, built so live airline and hotel supplier APIs can plug in later.',
        'type'      => 'Full Stack',
        'year'      => '2026',
        'tools'     => ['PHP', 'MySQL', 'JavaScript', 'CSS'],
        'desktop'   => 'skyline-desktop.jpg',
        'mobile'    => 'skyline-mobile.jpg',
        'live'      => '/skyline/index.php',
        'featured'  => true,
        'client'    => 'Personal Project',
        'role'      => 'Fullstack Developer',
        'gallery'   => ['skyline-gallery1.jpg', 'skyline-gallery2.jpg', 'skyline-gallery3.jpg', 'skyline-gallery4.jpg', 'skyline-gallery5.jpg', 'skyline-gallery6.jpg'],
        'overview'  => 'Skyline is a travel booking platform concept covering flights, hotels, airport transfers and full vacation packages in one place. Travellers can search and filter fares, browse hotels by country and city, and either book themselves or hand the request to an agent. It was built from scratch in PHP and MySQL with a vanilla JavaScript front end.',
        'overview2' => 'Search results currently use sample data. The code is structured with a provider layer, so live airline and hotel supplier APIs can be connected without rewriting the pages. The site detects the visitor\'s language automatically and ships in six languages, including right-to-left Arabic.',
        'features'  => [
            'Flight search with result filters and sorting by price, duration and stops',
            'Hotel browsing by country and city with a request-to-book flow',
            'Airport transfer and vacation enquiry forms',
            'Booking checkout with server-side totals and unique reference numbers',
            'Manage-booking lookup with rate limiting',
            'Contact and lead capture forms',
            'CSRF tokens, honeypot fields and hourly rate limits against spam',
            'Six languages with automatic detection: English, French, Spanish, Portuguese, Arabic (RTL) and Chinese',
        ],
    ],

];