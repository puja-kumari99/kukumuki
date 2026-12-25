<?php
/** Breadcrumb banner for the About page: copy on the left, curved photo on the right. */
$points = [
    ['bi-chat-square-text', 'Practical<br>Support'],
    ['bi-bar-chart-line', 'Business<br>Growth'],
    ['bi-shield-check', 'Compliance<br>&amp; Tax'],
    ['bi-people', 'Founder<br>Focused'],
];
?>
<section class="page-intro service-hero about-hero">
    <div class="container">
        <div class="service-hero__copy">
            <p class="eyebrow"><span class="eyebrow__line"></span> About Kukumuki</p>
            <h1>Good advice starts with <em>understanding the business.</em></h1>
            <p class="service-hero__text">Kukumuki Business Consulting works with founders and organisations on the practical questions behind registration, finance, compliance and growth.</p>
            <ul class="service-hero__points">
                <?php foreach ($points as [$icon, $label]): ?>
                    <li><i class="bi <?= $icon ?>" aria-hidden="true"></i><span><?= $label ?></span></li>
                <?php endforeach; ?>
            </ul>
            <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><span>/</span><span aria-current="page">About</span></nav>
        </div>

    </div>

    <!-- Photo with a curved edge; the gold lines are drawn in the same coordinates as the image -->
    <div class="about-photo">
        <svg viewBox="0 0 768 560" preserveAspectRatio="xMaxYMid slice" role="img" aria-label="Desk with a calculator, financial chart, pen and wooden blocks for growth, compliance, rupee and people">
            <defs>
                <clipPath id="about-photo-clip">
                    <path d="M276 0H768V506C660 534 520 548 380 546C230 540 100 516 0 490C40 420 66 296 105 210C145 128 205 56 276 0Z"/>
                </clipPath>
            </defs>
            <image href="<?= base_url('assets/images/about-banner.webp') ?>" width="768" height="560" clip-path="url(#about-photo-clip)"/>
            <g fill="none" stroke="#e8b65a" stroke-linecap="round">
                <path stroke-width="10" d="M276 0C205 56 145 128 105 210C66 296 40 420 0 490"/>
                <path stroke-width="8" d="M0 490C100 516 230 540 380 546C520 548 660 534 768 506"/>
            </g>
        </svg>
    </div>
</section>
