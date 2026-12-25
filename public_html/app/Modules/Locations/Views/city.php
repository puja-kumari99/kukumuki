<?php
/** City page: banner, then the text from Content/{slug}.md with a topic menu beside it. */
$name = $city['name'];
$serviceSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    'name'        => "Business consulting for {$name} businesses",
    'serviceType' => 'Business consulting',
    'areaServed'  => ['@type' => 'City', 'name' => $name],
    'provider'    => ['@type' => 'Organization', 'name' => 'Kukumuki Business Consulting Pvt. Ltd.', 'url' => base_url()],
    'url'         => site_url('business-consultants-in-' . $city['slug']),
];
?>
<?= view('Modules\Locations\Views\hero', [
    'heroEyebrow' => "Business consultants · {$name}",
    'heroTitle'   => 'Business <span class="hl-desk">Consultants</span> in <span class="hl-mob">' . esc($name) . '</span>',
    'heroIntro'   => $content['hero'],
    'crumbs'      => ['Home' => site_url('/'), 'Locations' => site_url('locations'), $name => null],
]) ?>

<section class="section city-article">
    <div class="container detail-grid">
        <aside class="detail-aside">
            <nav class="detail-nav" aria-label="Topics on this page">
                <p>On this page</p>
                <?php foreach ($content['sections'] as $section): ?>
                    <a href="#<?= esc($section['id'], 'attr') ?>"><?= esc($section['heading']) ?></a>
                <?php endforeach; ?>
            </nav>
        </aside>

        <div class="long-copy home-copy">
            <?php foreach ($content['sections'] as $section): ?>
                <section class="city-block" id="<?= esc($section['id'], 'attr') ?>">
                    <h2><?= esc($section['heading']) ?></h2>
                    <?= $section['html'] ?>
                </section>
            <?php endforeach; ?>

            <div class="content-callout city-callout">
                <p>Discuss your <?= esc($name) ?> requirement: call <a href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><?= esc(site_contact('phone')) ?></a> or <a href="<?= site_url('contact') ?>" data-bs-toggle="modal" data-bs-target="#qteModal">book a conversation</a>.</p>
            </div>
        </div>
    </div>
</section>

<!-- Same sections as the home page -->
<?= view('Modules\Home\Views\service_widget', ['services' => $services, 'widgetCity' => $city['slug']]) ?>
<?= view('Modules\Home\Views\sections\which_service', ['anchorCity' => $name]) ?>
<?= view('Modules\Home\Views\about_widget') ?>
<?= view('Modules\Home\Views\sections\documents') ?>
<?= view('Modules\Home\Views\sections\fees') ?>
<?= view('Modules\Home\Views\reviews_widget') ?>
<?= view('Modules\Home\Views\sections\office') ?>
<?= view('Modules\Home\Views\sections\choose', ['chooseCity' => $name]) ?>

<section class="section section--soft">
    <div class="container long-copy home-copy home-copy--wide">
        <p class="eyebrow"><span class="eyebrow__line"></span> Other locations</p>
        <h2>Business consultants in <em>other cities.</em></h2>
        <div class="city-links">
            <?php foreach ($cities as $slug => $item): ?>
                <?php if ($slug !== $city['slug']): ?>
                    <a href="<?= site_url('business-consultants-in-' . $slug) ?>"><?= esc($item['name']) ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= view('Modules\Home\Views\why_choose_widget') ?>
<script type="application/ld+json"><?= json_encode($serviceSchema, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>
<?= view('Modules\Locations\Views\page_schema', ['faqs' => $content['faqs'], 'crumbs' => []]) ?>
