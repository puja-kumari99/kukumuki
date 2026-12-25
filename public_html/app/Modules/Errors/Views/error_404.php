<section class="page-intro error-intro">
    <div class="container">
        <p class="error-code" aria-hidden="true">404</p>
        <h1>Page <em>not found.</em></h1>
        <p>The page you opened doesn't exist or has moved. Check the address, or choose where to go next.</p>
        <div class="error-actions">
            <a class="button button--accent" href="<?= site_url('/') ?>">Go to Home <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            <a class="button button--outline" href="<?= site_url('contact') ?>">Contact Us</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow"><span class="eyebrow__line"></span> Quick links</p>
            <h2>You may be <em>looking for.</em></h2>
        </div>
        <div class="error-links">
            <a href="<?= site_url('services') ?>"><i class="bi bi-briefcase" aria-hidden="true"></i> Our Services</a>
            <a href="<?= site_url('about') ?>"><i class="bi bi-building" aria-hidden="true"></i> About Us</a>
            <a href="<?= site_url('locations') ?>"><i class="bi bi-geo-alt" aria-hidden="true"></i> Locations</a>
            <a href="<?= site_url('reviews') ?>"><i class="bi bi-star" aria-hidden="true"></i> Reviews</a>
            <a href="<?= site_url('faqs') ?>"><i class="bi bi-question-circle" aria-hidden="true"></i> FAQs</a>
            <a href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><i class="bi bi-telephone" aria-hidden="true"></i> <?= esc(site_contact('phone')) ?></a>
        </div>
    </div>
</section>
