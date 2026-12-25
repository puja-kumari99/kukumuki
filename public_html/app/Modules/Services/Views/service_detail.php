<?php
$content = \Modules\Services\Models\ServiceContent::get($service['slug']);
$tabs = [
    'overview'  => 'Overview',
    'included'  => 'What’s included',
    'documents' => 'Documents',
    'process'   => 'Process',
    'fees'      => 'Fees',
    'faqs'      => 'FAQs',
];
?>
<?= view('Modules\Services\Views\service_hero', ['service' => $service]) ?>

<nav class="svc-tabs" aria-label="Sections on this page">
    <div class="container svc-tabs__list">
        <?php foreach ($tabs as $id => $label): ?>
            <a href="#<?= $id ?>"><?= esc($label) ?></a>
        <?php endforeach; ?>
    </div>
</nav>

<div class="container svc-layout">
    <div class="svc-main long-copy">
        <section class="svc-block" id="overview">
            <h2>Overview</h2>
            <?php foreach ($content['overview'] as $paragraph): ?>
                <p><?= esc($paragraph) ?></p>
            <?php endforeach; ?>

            <h3>Who usually needs this</h3>
            <ul class="svc-who">
                <?php foreach ($content['who'] as $item): ?>
                    <li><i class="bi bi-person-check" aria-hidden="true"></i> <?= esc($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="svc-block" id="included">
            <h2>What’s included</h2>
            <p>The final scope is agreed before work starts. It can cover:</p>
            <ul class="svc-included">
                <?php foreach ($service['features'] as $feature): ?>
                    <li><i class="bi bi-check-lg" aria-hidden="true"></i> <?= esc($feature) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="svc-block" id="documents">
            <h2>Documents required</h2>
            <p>This is the usual list. The exact checklist depends on your case.</p>
            <div class="copy-table">
                <table>
                    <thead>
                        <tr><th scope="col">For</th><th scope="col">Commonly needed</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($content['documents'] as $group => $list): ?>
                            <tr><td><?= esc($group) ?></td><td><?= esc($list) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="content-callout">
                <p>Please don’t send passwords, OTPs or net banking login details.</p>
            </div>
        </section>

        <section class="svc-block" id="process">
            <h2>How the process works</h2>
            <ol class="svc-steps">
                <?php foreach ($content['steps'] as $step => $text): ?>
                    <li><h3><?= esc($step) ?></h3><p><?= esc($text) ?></p></li>
                <?php endforeach; ?>
            </ol>
        </section>

        <section class="svc-block" id="fees">
            <h2>Fees</h2>
            <p><?= esc($content['fees']) ?></p>
            <p>Ask for the scope and fee in writing before work begins.</p>
            <p><a class="button" href="<?= site_url('contact') ?>" data-bs-toggle="modal" data-bs-target="#qteModal" data-service="<?= esc($service['title'], 'attr') ?>">Ask for a quote <i class="bi bi-arrow-right" aria-hidden="true"></i></a></p>
        </section>

        <section class="svc-block" id="faqs">
            <h2>Frequently asked questions</h2>
            <div class="service-faq-list">
                <?php $first = true; foreach ($content['faqs'] as $question => $answer): ?>
                    <details class="service-faq"<?= $first ? ' open' : '' ?>>
                        <summary><h3><?= esc($question) ?></h3></summary>
                        <p><?= esc($answer) ?></p>
                    </details>
                <?php $first = false; endforeach; ?>
            </div>
        </section>
    </div>

    <aside class="svc-aside">
        <div class="aside-card">
            <p class="eyebrow">Talk through your requirement</p>
            <h2>Start with a conversation.</h2>
            <p>We’ll learn what you’re trying to resolve and discuss whether this service is the right fit.</p>
            <a class="button button--full" href="<?= site_url('contact') ?>" data-bs-toggle="modal" data-bs-target="#qteModal" data-service="<?= esc($service['title'], 'attr') ?>">Request a consultation <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            <a class="aside-phone" href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><?= esc(site_contact('phone')) ?></a>
        </div>
        <div class="aside-links">
            <h2>Other services</h2>
            <?php foreach ($allServices as $otherService): ?>
                <?php if ($otherService['slug'] !== $service['slug']): ?>
                    <a href="<?= site_url('services/' . $otherService['slug']) ?>">
                        <?= esc($otherService['title']) ?><i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </aside>
</div>

<?= view('Modules\Services\Views\service_tabs_script') ?>
