<?= view('Modules\Locations\Views\hero', [
    'heroEyebrow' => 'Our locations · India',
    'heroTitle'   => 'Business <span class="hl-desk">Consultants</span> for <span class="hl-mob">Indian Cities</span>, Based in Hyderabad.',
    'heroIntro'   => 'Our office is in Hyderabad. Businesses in other cities can share records and discuss GST, registration, accounts, tax and funding work with us remotely.',
    'crumbs'      => ['Home' => site_url('/'), 'Locations' => null],
]) ?>

<section class="section section--cities">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow"><span class="eyebrow__line"></span> Choose your city</p>
            <h2>Where we <em>support businesses.</em></h2>
            <p>Select your city to see its page.</p>
        </div>

        <div class="city-grid">
            <?php foreach ($cities as $slug => $item): ?>
                <a class="city-card" href="<?= site_url('business-consultants-in-' . $slug) ?>">
                    <i class="bi bi-geo-alt" aria-hidden="true"></i>
                    <h3><?= esc($item['name']) ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container long-copy home-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> How remote support works</p>
        <h2>Working with us <em>from another city.</em></h2>
        <p>We don’t have branch offices in the cities listed above, apart from our Hyderabad office. Work for other locations is coordinated by phone and through the documents you share.</p>
        <p>Before starting, we agree on four things: how files will be sent, who approves figures and filings, what is included in the scope and how pending items will be reported. Some matters need your physical presence or a locally qualified professional. We’ll tell you when that applies.</p>
        <p><a class="text-link" href="<?= site_url('contact') ?>">Ask about your city <i class="bi bi-arrow-right"></i></a></p>
    </div>
</section>

<?= view('Modules\Home\Views\why_choose_widget') ?>
