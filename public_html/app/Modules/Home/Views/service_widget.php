<section class="section section--services">
    <div class="container">
        <div class="section-heading section-heading--split">
            <div>
                <p class="eyebrow"><span class="eyebrow__line"></span> What we help with</p>
                <h2>Our business<br><em>consulting services.</em></h2>
            </div>
            <div class="section-heading__aside">
                <p>Nine areas of work, from your first registration to monthly finance review. Open any service to see what it covers, or <a href="<?= site_url('contact') ?>">ask us where to start</a>.</p>
                <a class="text-link" href="<?= site_url('services') ?>">See all services <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        <div class="service-grid">
            <?php foreach ($services as $index => $srv): ?>
                <?php $cardUrl = (!empty($widgetCity) && \Modules\Locations\Models\CityModel::hasServicePage($widgetCity, $srv['slug']))
                    ? \Modules\Locations\Models\CityModel::serviceUrl($widgetCity, $srv['slug'])
                    : site_url('services/' . $srv['slug']); ?>
                <a class="service-card" href="<?= esc($cardUrl) ?>">
                    <span class="service-card__number"><?= sprintf('%02d', $index + 1) ?></span>
                    <span class="service-card__icon"><i class="bi <?= esc($srv['icon']) ?>"></i></span>
                    <h3><?= esc($srv['title']) ?></h3>
                    <p><?= esc($srv['desc']) ?></p>
                    <span class="service-card__link">Explore service <i class="bi bi-arrow-up-right"></i></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
