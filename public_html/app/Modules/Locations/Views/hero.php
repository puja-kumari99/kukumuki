<?php
/**
 * Location banner, styled like the home page hero.
 * Expects: $heroEyebrow, $heroTitle (trusted HTML), $heroIntro, $crumbs (label => url or null).
 */
$schema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => []];
$position = 0;
foreach ($crumbs as $label => $url) {
    $item = ['@type' => 'ListItem', 'position' => ++$position, 'name' => $label];
    if ($url !== null) {
        $item['item'] = $url;
    }
    $schema['itemListElement'][] = $item;
}
?>
<section class="hero hero--location">
    <div class="container hero__grid">
        <div class="hero__copy">
            <nav class="hero-crumbs" aria-label="Breadcrumb">
                <?php foreach ($crumbs as $label => $url): ?>
                    <?php if ($url !== null): ?>
                        <a href="<?= esc($url) ?>"><?= esc($label) ?></a><i class="bi bi-chevron-right" aria-hidden="true"></i>
                    <?php else: ?>
                        <span aria-current="page"><?= esc($label) ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__line"></span> <?= esc($heroEyebrow) ?></p>
            <h1><?= $heroTitle ?></h1>
            <p class="hero__intro"><?= esc($heroIntro) ?></p>
            <div class="hero__actions">
                <a class="button button--accent" href="<?= site_url('contact') ?>" data-bs-toggle="modal" data-bs-target="#qteModal">Let’s Talk Business <i class="bi bi-arrow-right"></i></a>
                <a class="button button--outline" href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><i class="bi bi-telephone"></i> <?= esc(site_contact('phone')) ?></a>
            </div>
            <ul class="hero__points">
                <li><i class="bi bi-check2-circle"></i> Office in Hyderabad</li>
                <li><i class="bi bi-check2-circle"></i> Remote support available</li>
                <li><i class="bi bi-check2-circle"></i> <a href="<?= site_url('services') ?>">Explore our services</a></li>
            </ul>
        </div>

        <div class="hero__visual">
            <img src="<?= base_url('assets/images/financial-planning-slider-960.webp') ?>" srcset="<?= base_url('assets/images/financial-planning-slider-640.webp') ?> 640w, <?= base_url('assets/images/financial-planning-slider-960.webp') ?> 960w, <?= base_url('assets/images/financial-planning-slider-1448.webp') ?> 1448w" sizes="(max-width: 900px) 92vw, 46vw" decoding="async" alt="Consultants reviewing financial charts and business plans" width="1448" height="1086" fetchpriority="high">
            <?= view('Modules\Contacts\Views\quoteform') ?>
        </div>
    </div>

    <div class="container">
        <div class="hero-strip">
            <a href="<?= site_url('services/business-registration') ?>"><i class="bi bi-building-add"></i><span><strong>Registration</strong>Company, LLP, firm</span></a>
            <a href="<?= site_url('services/gst-registration') ?>"><i class="bi bi-receipt-cutoff"></i><span><strong>GST &amp; Tax</strong>Returns and notices</span></a>
            <a href="<?= site_url('services/accounting-bookkeeping') ?>"><i class="bi bi-journal-bookmark"></i><span><strong>Accounting</strong>Books and payroll</span></a>
            <a href="<?= site_url('services/cfo-services') ?>"><i class="bi bi-bar-chart-line"></i><span><strong>Finance &amp; CFO</strong>Planning and funding</span></a>
        </div>
    </div>
</section>
<script type="application/ld+json"><?= json_encode($schema, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>
