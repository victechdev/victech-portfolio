# Akhabue E. Victor | Freelance Fullstack Web Developer

**I build online shops and web apps that help businesses sell.**

[**Visit victech.dev**](https://victech.dev) · [**See my projects**](https://victech.dev/projects) · [**Start a project**](https://victech.dev/contact)

[![Home page of victech.dev](docs/home.jpg)](https://victech.dev)

This is the source code of my portfolio website. I work with PHP, MySQL and JavaScript, from the page your customers see to the system behind it. I am available for freelance work, in Nigeria and worldwide.

## Client work

| Ricky Wurldz Jewelries | Nikki Kitchen | Airealent Real Estate |
| --- | --- | --- |
| [![Ricky Wurldz Jewelries](assets/images/rwj-desktop.jpg)](https://victech.dev/project-detail?id=ricky-wurldz) | [![Nikki Kitchen](assets/images/nikki-kitchen-desktop.jpg)](https://victech.dev/project-detail?id=nikki-kitchen) | [![Airealent Real Estate](assets/images/airealent-desktop.jpg)](https://victech.dev/project-detail?id=airealent) |
| Online jewelry store with cart, customer accounts, Paystack checkout and an admin panel | Restaurant website with a full menu, gallery and order inquiry form | Property website with filtered listings, photo galleries and tour requests |
| PHP, MySQL, JavaScript | PHP, JavaScript, CSS | PHP, JavaScript, CSS |

## Showcase projects

I made these to learn and to show what I can build.

| Tg-Muller Game World | Skyline Travel |
| --- | --- |
| [![Tg-Muller Game World](assets/images/tgm-desktop.JPG)](https://victech.dev/project-detail?id=tg-muller) | [![Skyline Travel](assets/images/skyline-desktop.jpg)](https://victech.dev/project-detail?id=skyline-travel) |
| Video game store with Stripe test-mode checkout, trade-in requests and an admin panel | Flight, hotel and transfer booking platform in six languages, using sample data |
| **SELAH Streetwear** | **VELORA Fitness** |
| [![SELAH Streetwear](assets/images/selah-desktop.jpg)](https://victech.dev/project-detail?id=selah) | [![VELORA Fitness](assets/images/velora-desktop.jpg)](https://victech.dev/project-detail?id=velora-fitness) |
| Streetwear shop with a turning 3D ring of models and a saved shopping bag | Gym website with class pages, trainer profiles and four fitness calculators |

## How this website is built

- **PHP without a framework.** Shared header, footer and project cards keep every page consistent.
- **One list for all projects.** The home page, the Projects page and every project page read from [`projects-data.php`](includes/projects-data.php).
- **Fast pictures.** The site makes small WebP copies of each screenshot by itself and loads them only when needed.
- **Contact form.** Input is checked and limited, line breaks are removed from the subject and address fields, and a hidden field catches spam robots.
- **Light and dark theme.** The visitor's choice is remembered.
- **Works on phones and computers,** with an animated particle background written in plain JavaScript.
- **Private details stay private.** They live in a settings file that is not published.

## Run it on your computer

You need PHP 8 with the `mbstring` and `gd` extensions, and Apache with `mod_rewrite`. XAMPP includes them.

1. Put this folder in `htdocs` and name it `victech-portfolio`.
2. Copy `includes/settings.example.php` to `includes/settings.php` and change the values to your own.
3. Start Apache and open `http://localhost/victech-portfolio/`.

There is no database to set up. The project previews open on victech.dev.

## Contact

Do you need an online shop, a business website or a web app?

- **Website:** [victech.dev/contact](https://victech.dev/contact)
- **Email:** [akhabuevictor6@gmail.com](mailto:akhabuevictor6@gmail.com)
- **LinkedIn:** [Victor Akhabue](https://www.linkedin.com/in/victor-akhabue-4bb23643a)

---

© 2026 Akhabue E. Victor. All rights reserved. The code is here to view. Client names, logos and pictures belong to their owners.
