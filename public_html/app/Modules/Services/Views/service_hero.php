<?php
/**
 * Banner for a service page: heading and points on the left, enquiry card on the right.
 * Badge, rating, heading, price and chips are set in app/Config/Site.php.
 */
$title  = $service['title'];
$site   = config('Site');
$banner = $site->serviceBanner;
$page   = $site->servicePages[$service['slug']] ?? [];

// A city service page passes $city (name and slug), $heroHeading and $docsAnchor
$city       = $city ?? null;
$docsAnchor = $docsAnchor ?? '#documents';
$heading    = !empty($heroHeading) ? $heroHeading : (!empty($page['heading']) ? $page['heading'] : $title . ' in India');

// Chips under the form: [icon, text, link]; the last two are used when no figures are set
$chips = array_values(array_filter([
    ['bi-star-fill', !empty($banner['rating']) ? $banner['rating'] : 'Google reviews', \Modules\Home\Models\GoogleReviews::URL],
    ['bi-patch-check-fill', $page['experts'] ?? '', ''],
    ['bi-bar-chart-fill', $page['count'] ?? '', ''],
], static fn ($chip) => $chip[1] !== ''));
if (count($chips) === 1) {
    $chips[] = ['bi-clipboard-check-fill', 'Scope agreed first', ''];
    $chips[] = ['bi-laptop-fill', 'Remote support', ''];
}
?>
<section class="svc-hero">
    <div class="container svc-hero__grid">
        <div class="svc-hero__copy">
            <nav class="svc-crumbs" aria-label="Breadcrumb">
                <a href="<?= site_url('/') ?>">Home</a><i class="bi bi-chevron-right" aria-hidden="true"></i>
                <?php if ($city): ?>
                    <a href="<?= site_url('business-consultants-in-' . $city['slug']) ?>"><?= esc($city['name']) ?></a><i class="bi bi-chevron-right" aria-hidden="true"></i>
                <?php else: ?>
                    <a href="<?= site_url('services') ?>">Services</a><i class="bi bi-chevron-right" aria-hidden="true"></i>
                <?php endif; ?>
                <span aria-current="page"><?= esc($title) ?></span>
            </nav>
            <?php if (!empty($banner['badge'])): ?>
                <p class="svc-badge"><i class="bi bi-shield-fill-check" aria-hidden="true"></i> <?= esc($banner['badge']) ?></p>
            <?php endif; ?>
            <h1><?= esc($heading) ?></h1>

            <ul class="svc-hero__points">
                <?php foreach ($service['features'] as $feature): ?>
                    <li><i class="bi bi-check-lg" aria-hidden="true"></i> <?= esc($feature) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php if ($docsAnchor !== ''): ?>
                <a class="svc-hero__docs" href="<?= esc($docsAnchor, 'attr') ?>"><i class="bi bi-file-earmark-text" aria-hidden="true"></i> View documents required</a>
            <?php endif; ?>
        </div>

        <div class="svc-lead">
            <h2>Get help with <?= esc($title) ?></h2>
            <?= view('Modules\Contacts\Views\form_service_lead', ['leadService' => $title . ($city ? ' - ' . $city['name'] : '')]) ?>
            <ul class="svc-lead__chips">
                <?php foreach ($chips as [$icon, $text, $link]): ?>
                    <li>
                        <?php if ($link !== ''): ?>
                            <a href="<?= esc($link, 'attr') ?>" target="_blank" rel="noopener noreferrer"><i class="bi <?= $icon ?>" aria-hidden="true"></i> <?= esc($text) ?></a>
                        <?php else: ?>
                            <i class="bi <?= $icon ?>" aria-hidden="true"></i> <?= esc($text) ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
