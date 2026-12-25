<?php
$navServices = (new \Modules\Services\Models\ServiceModel())->getAll();
$currentPage = (string) ($page ?? '');
$servicesActive = in_array($currentPage, ['services', 'service-detail'], true);
$resourcesActive = strpos($currentPage, 'blog') === 0 || $currentPage === 'faqs';
// City pages name their city; the office itself is in Hyderabad, so the wording says "for"
$topbarText = ($currentPage === 'locations' && !empty($city['name']))
    ? 'Business consulting for ' . $city['name'] . ', India'
    : 'Business-first consulting · Pan-India';
?>
<div class="topbar">
    <div class="container topbar__inner">
        <span class="topbar__place"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> <?= esc($topbarText) ?></span>
        <div class="topbar__links">
            <a href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><i class="bi bi-telephone-fill" aria-hidden="true"></i> <?= esc(site_contact('phone')) ?></a>
            <?php if (!empty($mail)): ?>
                <a href="mailto:<?= esc($mail, 'attr') ?>"><i class="bi bi-envelope-fill" aria-hidden="true"></i> <?= esc($mail) ?></a>
            <?php endif; ?>
            <a href="<?= site_url('contact') ?>">Speak with us <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
    </div>
</div>

<header class="site-header">
    <div class="container site-header__inner">
        <a class="brand" href="<?= site_url('/') ?>" aria-label="Kukumuki Business Consulting home">
            <img class="brand__logo" src="<?= base_url('assets/images/logo/logo-440.webp') ?>" alt="Kukumuki Business Consulting" width="220" height="55">
        </a>

        <nav class="primary-nav" id="primary-navigation" aria-label="Main navigation">
            <a class="nav-logo" href="<?= site_url('/') ?>" aria-label="Kukumuki Business Consulting home">
                <img src="<?= base_url('assets/images/logo/logo-440.webp') ?>" alt="Kukumuki Business Consulting" width="220" height="55" loading="lazy">
            </a>
            <a href="<?= site_url('/') ?>" class="<?= $currentPage === 'home' ? 'is-active' : '' ?>">Home</a>
            <div class="nav-item">
                <a href="<?= site_url('about') ?>" class="<?= in_array($currentPage, ['about', 'what-we-do', 'how-we-work', 'why-us'], true) ? 'is-active' : '' ?>">About</a>
                <button class="nav-caret" type="button" aria-expanded="false" aria-controls="nav-about" aria-label="Show about pages"><i class="bi bi-chevron-down" aria-hidden="true"></i></button>
                <div class="nav-sub" id="nav-about">
                    <a href="<?= site_url('about') ?>"><i class="bi bi-building" aria-hidden="true"></i> About Us</a>
                    <a href="<?= site_url('what-we-do') ?>"><i class="bi bi-briefcase" aria-hidden="true"></i> What We Do</a>
                    <a href="<?= site_url('how-we-work') ?>"><i class="bi bi-diagram-3" aria-hidden="true"></i> How We Work</a>
                    <a href="<?= site_url('why-us') ?>"><i class="bi bi-patch-check" aria-hidden="true"></i> Why Us</a>
                </div>
            </div>

            <div class="nav-item">
                <a href="<?= site_url('services') ?>" class="<?= $servicesActive ? 'is-active' : '' ?>">Services</a>
                <button class="nav-caret" type="button" aria-expanded="false" aria-controls="nav-services" aria-label="Show services"><i class="bi bi-chevron-down" aria-hidden="true"></i></button>
                <div class="nav-sub nav-sub--wide" id="nav-services">
                    <?php foreach ($navServices as $item): ?>
                        <a href="<?= site_url('services/' . $item['slug']) ?>"><i class="bi <?= esc($item['icon'], 'attr') ?>" aria-hidden="true"></i> <?= esc($item['title']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="nav-item">
                <a href="<?= site_url('blog') ?>" class="<?= $resourcesActive ? 'is-active' : '' ?>">Resources</a>
                <button class="nav-caret" type="button" aria-expanded="false" aria-controls="nav-resources" aria-label="Show resources"><i class="bi bi-chevron-down" aria-hidden="true"></i></button>
                <div class="nav-sub" id="nav-resources">
                    <a href="<?= site_url('blog') ?>"><i class="bi bi-newspaper" aria-hidden="true"></i> Business resources</a>
                    <a href="<?= site_url('faqs') ?>"><i class="bi bi-question-circle" aria-hidden="true"></i> FAQs</a>
                </div>
            </div>

            <a href="<?= site_url('reviews') ?>" class="<?= $currentPage === 'reviews' ? 'is-active' : '' ?>">Reviews</a>
            <a href="<?= site_url('contact') ?>" class="<?= $currentPage === 'contact' ? 'is-active' : '' ?>">Contact</a>
            <a href="<?= site_url('contact') ?>" class="nav-book" data-bs-toggle="modal" data-bs-target="#qteModal">Book a Conversation</a>
        </nav>
        <button class="nav-backdrop" type="button" aria-label="Close menu" tabindex="-1"></button>

        <a class="button button--small button--accent header-cta" href="<?= site_url('contact') ?>" data-bs-toggle="modal" data-bs-target="#qteModal">
            Book a Conversation <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>

        <div class="header-mobile">
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
