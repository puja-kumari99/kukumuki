<?php
// Email, website and social links come from Config\Site; empty values are not shown
$socialLinks = array_filter([
    'Facebook'  => ['url' => $facebookhtml ?? '', 'icon' => 'bi-facebook'],
    'Instagram' => ['url' => $instagramhtml ?? '', 'icon' => 'bi-instagram'],
    'LinkedIn'  => ['url' => $linkedinhtml ?? '', 'icon' => 'bi-linkedin'],
    'YouTube'   => ['url' => $youtubehtml ?? '', 'icon' => 'bi-youtube'],
    'Google Business Profile' => ['url' => $googlehtml ?? '', 'icon' => 'bi-google'],
], static fn ($link) => $link['url'] !== '');
$quickLinks = [
    'about'    => 'About Us',
    'what-we-do'  => 'What We Do',
    'how-we-work' => 'How We Work',
    'why-us'      => 'Why Us',
    'services' => 'Business Consulting',
    'blog'     => 'Blog',
    'faqs'     => 'FAQs',
    'reviews'  => 'Reviews',
    'locations' => 'Locations',
    'contact'  => 'Contact',
];
$footerServices = [
    'business-registration'                => 'Business Registration',
    'gst-registration'                     => 'GST Compliance',
    'accounting-bookkeeping'               => 'Accounting &amp; Bookkeeping',
    'financial-planning-business-strategy' => 'Finance &amp; Growth Advisory',
    'income-tax-itr'                       => 'Taxation &amp; Returns',
    'cfo-services'                         => 'Virtual CFO Services',
    'project-finance'                      => 'Project Finance',
    'payroll'                              => 'Payroll Management',
    'msme-udyam'                           => 'MSME / Udyam Advisory',
];
// City pages, listed in a row under the columns
$footerCities = (new \Modules\Locations\Models\CityModel())->getAll();
?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-main">
            <div class="footer-brand">
                <a class="brand brand--footer" href="<?= site_url('/') ?>">
                    <img class="brand__logo brand__logo--footer" src="<?= base_url('assets/images/logo/logo-white.webp') ?>" alt="Kukumuki Business Consulting" width="640" height="159" loading="lazy">
                </a>
                <p>Business registration, GST, taxation, accounting and financial consulting in Hyderabad.</p>
                <a class="footer-phone" href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><i class="bi bi-telephone-fill" aria-hidden="true"></i> <?= esc(site_contact('phone')) ?></a>
            </div>

            <nav class="footer-links" aria-label="Quick links">
                <h2>Quick Links</h2>
                <?php foreach ($quickLinks as $path => $label): ?>
                    <a href="<?= site_url($path) ?>"><i class="bi bi-chevron-right" aria-hidden="true"></i> <?= $label ?></a>
                <?php endforeach; ?>
            </nav>

            <nav class="footer-links" aria-label="Our services">
                <h2>Our Services</h2>
                <?php foreach ($footerServices as $slug => $label): ?>
                    <a href="<?= site_url('services/' . $slug) ?>"><i class="bi bi-chevron-right" aria-hidden="true"></i> <?= $label ?></a>
                <?php endforeach; ?>
            </nav>

            <div class="footer-address">
                <h2>Hyderabad Office</h2>
                <ul>
                    <?php if (!empty($address)): ?>
                    <li>
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                        <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($address ?? '') ?>" target="_blank" rel="noopener noreferrer"><?= esc($address ?? '') ?></a>
                    </li>
                    <?php endif; ?>
                    <?php if (!empty($mail)): ?>
                        <li><i class="bi bi-envelope-fill" aria-hidden="true"></i> <a href="mailto:<?= esc($mail, 'attr') ?>"><?= esc($mail) ?></a></li>
                    <?php endif; ?>
                    <?php if (!empty($companydomain)): ?>
                        <li><i class="bi bi-globe" aria-hidden="true"></i> <a href="https://<?= esc($companydomain, 'attr') ?>">www.<?= esc($companydomain) ?></a></li>
                    <?php endif; ?>
                </ul>
                <div class="footer-social">
                    <?php foreach ($socialLinks as $name => $link): ?>
                        <a href="<?= esc($link['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= $name ?>"><i class="bi <?= $link['icon'] ?>" aria-hidden="true"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <nav class="footer-cities" aria-label="Business consultants by city">
            <h2>Our Locations</h2>
            <ul>
                <?php foreach ($footerCities as $slug => $item): ?>
                    <li><a href="<?= site_url('business-consultants-in-' . $slug) ?>" title="Business Consultants in <?= esc($item['name'], 'attr') ?>"><?= esc($item['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <nav class="footer-cities" aria-label="Popular in Hyderabad">
            <h2>Popular in Hyderabad</h2>
            <ul>
                <li><a href="<?= site_url('ca-services-in-hyderabad') ?>">CA Services</a></li>
                <li><a href="<?= site_url('tax-consultant-in-hyderabad') ?>">Tax Consultant</a></li>
                <li><a href="<?= site_url('gst-registration-in-hyderabad') ?>">GST Registration</a></li>
                <li><a href="<?= site_url('gst-consultant-in-hyderabad') ?>">GST Consultant</a></li>
                <li><a href="<?= site_url('llp-registration-in-hyderabad') ?>">LLP Registration</a></li>
                <li><a href="<?= site_url('private-limited-company-registration-in-hyderabad') ?>">Pvt Ltd Registration</a></li>
                <li><a href="<?= site_url('income-tax-return-filing-in-hyderabad') ?>">Income Tax Consultant</a></li>
                <li><a href="<?= site_url('accounting-and-bookkeeping-services-in-hyderabad') ?>">Accounting Services</a></li>
            </ul>
        </nav>

        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> <?= esc(rtrim($company3 ?? '', '.')) ?>. All Rights Reserved.</span>
            <div>
                <a href="<?= site_url('privacy-policy') ?>">Privacy Policy</a>
                <a href="<?= site_url('terms-and-conditions') ?>">Terms &amp; Conditions</a>
                <a href="<?= site_url('sitemap.xml') ?>">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

<?= view('Modules\Contacts\Views\quotemodal') ?>

<div class="quick-contact">
    <?php if (($page ?? '') === 'reviews'): ?>
        <button class="quick-contact__review" type="button" data-bs-toggle="modal" data-bs-target="#reviewModal" aria-label="Write a review"><i class="bi bi-pencil-square" aria-hidden="true"></i><span>Write a Review</span></button>
    <?php endif; ?>
    <a class="quick-contact__call" href="tel:<?= esc(site_contact('tel'), 'attr') ?>" aria-label="Call now"><i class="bi bi-telephone-fill"></i><span>Call now</span></a>
    <button class="quick-contact__consult" type="button" data-bs-toggle="modal" data-bs-target="#qteModal" aria-label="Consult: book a consultation"><i class="bi bi-calendar-check-fill" aria-hidden="true"></i><span>Consult</span></button>
    <a class="quick-contact__wa" href="<?= esc(site_contact('wa_url'), 'attr') ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp chat"><i class="bi bi-whatsapp" aria-hidden="true"></i><span>WhatsApp</span></a>
</div>

<script src="<?= base_url('assets/js/vendor/bootstrap.bundle.min.js') ?>" defer></script>
<script src="<?= base_url('assets/js/form.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/form.js') ?>" defer></script>
<script>
    const menuToggle = document.querySelector('.menu-toggle');
    const primaryNavigation = document.querySelector('.primary-nav');
    const navBackdrop = document.querySelector('.nav-backdrop');

    if (menuToggle && primaryNavigation) {
        const setMenuOpen = (open) => {
            menuToggle.setAttribute('aria-expanded', String(open));
            menuToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
            primaryNavigation.classList.toggle('is-open', open);
            document.body.classList.toggle('nav-open', open);
        };

        menuToggle.addEventListener('click', () => {
            setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
        });

        if (navBackdrop) {
            navBackdrop.addEventListener('click', () => setMenuOpen(false));
        }

        primaryNavigation.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMenuOpen(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setMenuOpen(false);
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 900) {
                setMenuOpen(false);
            }
        });
    }

    const navCarets = document.querySelectorAll('.nav-caret');
    const closeSubmenus = (except) => {
        navCarets.forEach((caret) => {
            if (caret === except) return;
            caret.setAttribute('aria-expanded', 'false');
            caret.closest('.nav-item').classList.remove('is-expanded');
        });
    };
    navCarets.forEach((caret) => {
        caret.addEventListener('click', () => {
            const open = caret.getAttribute('aria-expanded') !== 'true';
            closeSubmenus(caret);
            caret.setAttribute('aria-expanded', String(open));
            caret.closest('.nav-item').classList.toggle('is-expanded', open);
        });
    });
    document.addEventListener('click', (event) => {
        if (!event.target.closest('.nav-item')) closeSubmenus();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeSubmenus();
    });

    const quoteModal = document.querySelector('#qteModal');
    if (quoteModal) {
        // A button with data-service preselects that service
        quoteModal.addEventListener('show.bs.modal', (event) => {
            const service = event.relatedTarget && event.relatedTarget.dataset.service;
            if (service) quoteModal.querySelector('select[name="service"]').value = service;
        });

        // Start with a clean form every time the modal is reopened
        quoteModal.addEventListener('hidden.bs.modal', () => {
            quoteModal.querySelector('form').reset();
            quoteModal.querySelector('#resultquotemodal').innerHTML = '';
            quoteModal.querySelectorAll('.field-error-msg').forEach((el) => el.remove());
            quoteModal.querySelectorAll('.input-error-highlight').forEach((el) => el.classList.remove('input-error-highlight'));
        });
    }

    // Side topic menus: mark the section being read
    document.querySelectorAll('.detail-nav').forEach((nav) => {
        const links = [...nav.querySelectorAll('a[href^="#"]')];
        const targets = links.map((link) => document.getElementById(link.hash.slice(1)));
        let current = -1;
        let queued = false;

        const update = () => {
            queued = false;
            let index = 0;
            targets.forEach((target, i) => {
                if (target && target.getBoundingClientRect().top <= 180) index = i;
            });
            if (index === current) return;
            current = index;
            links.forEach((link, i) => {
                link.classList.toggle('is-active', i === index);
                if (i === index) link.setAttribute('aria-current', 'location');
                else link.removeAttribute('aria-current');
            });
            // Scroll only the menu (never the page) so the active topic stays visible
            const box = nav.getBoundingClientRect();
            const item = links[index].getBoundingClientRect();
            if (item.top < box.top + 8) nav.scrollTop -= box.top + 8 - item.top;
            else if (item.bottom > box.bottom - 8) nav.scrollTop += item.bottom - box.bottom + 8;
        };

        const queue = () => {
            if (!queued) {
                queued = true;
                requestAnimationFrame(update);
            }
        };
        window.addEventListener('scroll', queue, { passive: true });
        window.addEventListener('resize', queue);
        update();
    });

    const googleReviewSlider = document.querySelector('#google-review-slider');
    if (googleReviewSlider) {
        const previousReview = document.querySelector('.google-review-arrow--prev');
        const nextReview = document.querySelector('.google-review-arrow--next');
        const scrollReviewSlider = (direction) => {
            const card = googleReviewSlider.querySelector('.home-review-card');
            const gap = 14;
            const amount = card ? card.getBoundingClientRect().width + gap : 320;
            googleReviewSlider.scrollBy({ left: amount * direction, behavior: 'smooth' });
        };

        if (previousReview) previousReview.addEventListener('click', () => scrollReviewSlider(-1));
        if (nextReview) nextReview.addEventListener('click', () => scrollReviewSlider(1));
    }
</script>
</body>
</html>
