<?php
/**
 * City service page, e.g. GST Registration in Hyderabad.
 * Same layout as the general service page: banner with enquiry card, section tabs, text and side panel.
 * The text comes from Content/services/{city}/{service}.md.
 */
use Modules\Locations\Models\CityModel;

$name    = $city['name'];
$h1      = !empty($content['h1']) ? $content['h1'] : $service['title'] . ' in ' . $name;
$pageUrl = CityModel::serviceUrl($city['slug'], $service['slug']);

// "View documents required" jumps to the first section whose heading starts with "Documents"
$docsAnchor = '';
foreach ($content['sections'] as $section) {
    if (stripos($section['heading'], 'documents') === 0) {
        $docsAnchor = '#' . $section['id'];
        break;
    }
}

$schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    'name'        => $h1,
    'serviceType' => $service['title'],
    'areaServed'  => ['@type' => 'City', 'name' => $name],
    'provider'    => ['@type' => 'Organization', 'name' => 'Kukumuki Business Consulting Pvt. Ltd.', 'url' => base_url()],
    'url'         => $pageUrl,
];

// Other services in this city, and this service in other cities (only pages that exist)
$sameCity = [];
foreach ($services as $item) {
    if ($item['slug'] !== $service['slug']) {
        $sameCity[] = [
            'label' => $item['title'],
            'url'   => CityModel::hasServicePage($city['slug'], $item['slug'])
                ? CityModel::serviceUrl($city['slug'], $item['slug'])
                : site_url('services/' . $item['slug']),
        ];
    }
}
$sameService = [];
foreach ($cities as $slug => $item) {
    if ($slug !== $city['slug'] && CityModel::hasServicePage($slug, $service['slug'])) {
        $sameService[] = ['label' => $item['name'], 'url' => CityModel::serviceUrl($slug, $service['slug'])];
    }
}
?>
<?= view('Modules\Services\Views\service_hero', [
    'service'      => $service,
    'city'         => $city,
    'heroHeading'  => $h1,
    'docsAnchor'   => $docsAnchor,
]) ?>

<nav class="svc-tabs" aria-label="Sections on this page">
    <div class="container svc-tabs__list">
        <?php foreach ($content['sections'] as $section): ?>
            <a href="#<?= esc($section['id'], 'attr') ?>"><?= esc($section['heading']) ?></a>
        <?php endforeach; ?>
    </div>
</nav>

<div class="container svc-layout">
    <div class="svc-main long-copy">
        <?php foreach ($content['sections'] as $section): ?>
            <section class="svc-block" id="<?= esc($section['id'], 'attr') ?>">
                <h2><?= esc($section['heading']) ?></h2>
                <?= $section['html'] ?>
            </section>
        <?php endforeach; ?>
    </div>

    <aside class="svc-aside">
        <div class="aside-card">
            <p class="eyebrow">Talk through your requirement</p>
            <h2>Start with a conversation.</h2>
            <p>Tell us what you're trying to sort out in <?= esc($name) ?>. We'll say whether this service fits.</p>
            <a class="button button--full" href="<?= site_url('contact') ?>" data-bs-toggle="modal" data-bs-target="#qteModal" data-service="<?= esc($service['title'], 'attr') ?>">Request a consultation <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            <a class="aside-phone" href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><?= esc(site_contact('phone')) ?></a>
        </div>
        <div class="aside-links">
            <h2>Other services in <?= esc($name) ?></h2>
            <?php foreach ($sameCity as $link): ?>
                <a href="<?= esc($link['url']) ?>">
                    <?= esc($link['label']) ?><i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </aside>
</div>

<?php if ($sameService !== []): ?>
<section class="section section--soft">
    <div class="container long-copy home-copy home-copy--wide">
        <h2><?= esc($service['title']) ?> in <em>other cities.</em></h2>
        <div class="city-links">
            <?php foreach ($sameService as $link): ?>
                <a href="<?= esc($link['url']) ?>"><?= esc($link['label']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?= view('Modules\Home\Views\reviews_widget') ?>
<?= view('Modules\Home\Views\sections\office') ?>
<?= view('Modules\Home\Views\why_choose_widget') ?>
<?= view('Modules\Services\Views\service_tabs_script') ?>
<script type="application/ld+json"><?= json_encode($schema, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>
<?= view('Modules\Locations\Views\page_schema', [
    'faqs'   => $content['faqs'],
    'crumbs' => ['Home' => site_url('/'), $name => site_url('business-consultants-in-' . $city['slug']), $service['title'] => null],
]) ?>
