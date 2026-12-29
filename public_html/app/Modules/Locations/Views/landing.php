<?php
/**
 * Hyderabad landing page, e.g. /ca-services-in-hyderabad.
 * Same layout as a city service page; text from Content/landing/{slug}.md.
 */
use Modules\Locations\Models\CityModel;

$name    = $city['name'];
$h1      = $content['h1'] !== '' ? $content['h1'] : $content['title'];
$pageUrl = site_url($slug);
$crumb   = $content['crumb'] !== '' ? $content['crumb'] : $h1;

// Banner uses the related service, with this page's own label and points
$heroService = $service;
$heroService['title'] = $crumb;
if ($content['points'] !== '') {
    $heroService['features'] = array_values(array_filter(array_map('trim', explode(' ; ', $content['points']))));
}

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
    'serviceType' => $crumb,
    'description' => $content['meta'],
    'areaServed'  => ['@type' => 'City', 'name' => $name],
    'provider'    => [
        '@type'     => 'ProfessionalService',
        'name'      => 'Kukumuki Business Consulting Pvt. Ltd.',
        'url'       => base_url(),
        'telephone' => site_contact('phone'),
        'address'   => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'MIG-76, D R Colony-1, KPHB Colony, beside GHMC NTR Park, JNTU',
            'addressLocality' => 'Hyderabad',
            'addressRegion'   => 'Telangana',
            'postalCode'      => '500072',
            'addressCountry'  => 'IN',
        ],
    ],
    'url'         => $pageUrl,
];

// Related Hyderabad pages: other landing pages and Hyderabad service pages
$related = [];
$labels  = [
    'ca-services-in-hyderabad'                          => 'CA services in Hyderabad',
    'tax-consultant-in-hyderabad'                       => 'Tax consultant in Hyderabad',
    'gst-consultant-in-hyderabad'                       => 'GST consultant in Hyderabad',
    'llp-registration-in-hyderabad'                     => 'LLP registration in Hyderabad',
    'private-limited-company-registration-in-hyderabad' => 'Pvt Ltd company registration in Hyderabad',
    'chartered-accountant-in-hyderabad'                 => 'Chartered accountant in Hyderabad',
    'chartered-accountant-firms-in-hyderabad'           => 'Chartered accountant firms in Hyderabad',
    'ca-firms-in-hyderabad'                             => 'CA firms in Hyderabad',
    'gst-registration-near-me'                          => 'GST registration near me',
    'gst-for-house-registration-in-hyderabad'           => 'GST for house registration in Hyderabad',
    'ca-companies-in-hyderabad'                         => 'CA companies in Hyderabad',
    'ca-firms-in-ameerpet-hyderabad'                    => 'CA firms in Ameerpet',
    'ca-firms-in-banjara-hills-hyderabad'               => 'CA firms in Banjara Hills',
    'ca-firms-in-madhapur-hyderabad'                    => 'CA firms in Madhapur',
    'cost-accountant-in-hyderabad'                      => 'Cost accountant in Hyderabad',
    'chartered-accountants-in-secunderabad'             => 'Chartered accountants in Secunderabad',
    'gst-registration-charges-in-hyderabad'             => 'GST registration charges in Hyderabad',
    'llc-registration'                                  => 'LLC registration',
    'big-four-accounting-firms'                         => 'Big Four accounting firms',
    'food-licence-registration-in-hyderabad'            => 'Food licence registration in Hyderabad',
    'labour-licence-registration-in-hyderabad'          => 'Labour licence registration in Hyderabad',
];
foreach (array_keys(CityModel::landingPages()) as $other) {
    if ($other !== $slug) {
        $related[] = ['label' => $labels[$other] ?? $other, 'url' => site_url($other)];
    }
}
foreach ($services as $item) {
    if (CityModel::hasServicePage('hyderabad', $item['slug'])) {
        $related[] = ['label' => $item['title'] . ' in Hyderabad', 'url' => CityModel::serviceUrl('hyderabad', $item['slug'])];
    }
}
$related = array_slice($related, 0, 10);
?>
<?= view('Modules\Services\Views\service_hero', [
    'service'     => $heroService,
    'city'        => $city,
    'heroHeading' => $h1,
    'docsAnchor'  => $docsAnchor,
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
        <?php if ($content['answer'] !== ''): ?>
            <div class="quick-answer">
                <p class="quick-answer__label">In short</p>
                <p><?= $content['answer'] ?></p>
                <?php if ($content['updated'] !== ''): ?>
                    <p class="quick-answer__meta">Last reviewed <time datetime="<?= esc($content['updated'], 'attr') ?>"><?= esc(date('j M Y', strtotime($content['updated']))) ?></time> · Kukumuki Business Consulting, KPHB Colony, Hyderabad</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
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
            <p>Tell us what you need sorted in <?= esc($name) ?>. We'll tell you whether it's work we take on, and what it involves.</p>
            <a class="button button--full" href="<?= site_url('contact') ?>" data-bs-toggle="modal" data-bs-target="#qteModal" data-service="<?= esc($crumb, 'attr') ?>">Request a consultation <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            <a class="aside-phone" href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><?= esc(site_contact('phone')) ?></a>
        </div>
        <div class="aside-links">
            <h2>More for Hyderabad businesses</h2>
            <?php foreach ($related as $link): ?>
                <a href="<?= esc($link['url']) ?>">
                    <?= esc($link['label']) ?><i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </aside>
</div>

<?= view('Modules\Home\Views\reviews_widget') ?>
<?= view('Modules\Home\Views\sections\office') ?>
<?= view('Modules\Home\Views\why_choose_widget') ?>
<?= view('Modules\Services\Views\service_tabs_script') ?>
<script type="application/ld+json"><?= json_encode($schema, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?></script>
<?= view('Modules\Locations\Views\page_schema', [
    'faqs'     => $content['faqs'],
    'crumbs'   => ['Home' => site_url('/'), $name => site_url('business-consultants-in-hyderabad'), $crumb => null],
    'pageUrl'  => $pageUrl,
    'pageName' => $content['title'],
    'pageDesc' => $content['meta'],
    'updated'  => $content['updated'],
]) ?>
