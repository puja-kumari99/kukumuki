<?php
// Extra words that the hero search should match for each service
$heroKeywords = [
    'business-registration'                => 'company private limited pvt ltd llp opc partnership proprietorship firm section 8 society incorporation startup',
    'gst-registration'                     => 'gst return filing notice input tax credit eway bill',
    'income-tax-itr'                       => 'itr income tax return filing notice appeal',
    'accounting-bookkeeping'               => 'accounts books tally zoho quickbooks xero reconciliation',
    'financial-planning-business-strategy' => 'budget forecast cash flow growth plan',
    'msme-udyam'                           => 'msme udyam udyog aadhaar small business',
    'project-finance'                      => 'loan funding project report bank investor',
    'payroll'                              => 'salary employees payslip pf esi',
    'cfo-services'                         => 'cfo virtual finance mis reporting working capital',
];
$heroServices = (new \Modules\Services\Models\ServiceModel())->getAll();
?>

<section class="hero hero--home">
    <div class="container hero__grid">
        <div class="hero__copy">
            <p class="hero-pill"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Business consultants · India</p>
            <h1>Business <span class="hl-desk">Consultants</span> in <span class="hl-mob">India</span> for Clearer Decisions.</h1>
            <p class="hero__intro">Kukumuki helps businesses organise registration, GST, income tax, accounting, finance and growth decisions with clear scope and practical follow-through.</p>

            <div class="service-finder">
                <label class="service-finder__title" for="service-finder-input"><i class="bi bi-search" aria-hidden="true"></i> Find the service you need</label>
                <!-- Without JavaScript the button opens the services page -->
                <form class="service-finder__form" action="<?= site_url('services') ?>" method="get" role="search">
                    <input type="search" id="service-finder-input" placeholder="Try GST, ITR, company, loan…" autocomplete="off" aria-controls="service-finder-results">
                    <button type="submit" aria-label="Search services"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                </form>
                <ul class="service-finder__results" id="service-finder-results" hidden>
                    <?php foreach ($heroServices as $item): ?>
                        <li data-search="<?= esc(strtolower($item['title'] . ' ' . ($heroKeywords[$item['slug']] ?? '')), 'attr') ?>" hidden>
                            <a href="<?= site_url('services/' . $item['slug']) ?>"><i class="bi <?= esc($item['icon'], 'attr') ?>" aria-hidden="true"></i> <?= esc($item['title']) ?></a>
                        </li>
                    <?php endforeach; ?>
                    <li class="service-finder__none" hidden>
                        <a href="<?= site_url('contact') ?>"><i class="bi bi-chat-dots" aria-hidden="true"></i> No match found. Tell us what you need</a>
                    </li>
                </ul>
            </div>

            <ul class="hero__points">
                <li><i class="bi bi-check2-circle"></i> Office in KPHB Colony</li>
                <li><i class="bi bi-check2-circle"></i> Remote support available</li>
                <li><i class="bi bi-check2-circle"></i> <a href="<?= site_url('services') ?>">Explore our services</a></li>
            </ul>
        </div>

        <div class="hero__visual">
            <div class="hero-photo">
                <img src="<?= base_url('assets/images/financial-planning-slider-960.webp') ?>" srcset="<?= base_url('assets/images/financial-planning-slider-640.webp') ?> 640w, <?= base_url('assets/images/financial-planning-slider-960.webp') ?> 960w, <?= base_url('assets/images/financial-planning-slider-1448.webp') ?> 1448w" sizes="(max-width: 900px) 92vw, 46vw" decoding="async" alt="Business consultant in India reviewing financial plans and growth priorities" width="1448" height="1086" fetchpriority="high">
                <span class="hero-chip hero-chip--one"><i class="bi bi-building-check" aria-hidden="true"></i> Company setup</span>
                <span class="hero-chip hero-chip--two"><i class="bi bi-receipt" aria-hidden="true"></i> GST &amp; ITR filing</span>
                <span class="hero-chip hero-chip--three"><i class="bi bi-journal-check" aria-hidden="true"></i> Books &amp; payroll</span>
            </div>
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

<script>
    (() => {
        const input = document.querySelector('#service-finder-input');
        const list = document.querySelector('#service-finder-results');
        if (!input || !list) return;

        const items = [...list.querySelectorAll('li[data-search]')];
        const none = list.querySelector('.service-finder__none');

        // Every typed word must appear in the service title or keywords
        const filter = () => {
            const words = input.value.toLowerCase().split(/\s+/).filter(Boolean);
            let matches = 0;
            items.forEach((item) => {
                const show = words.length > 0 && words.every((word) => item.dataset.search.includes(word));
                item.hidden = !show;
                if (show) matches++;
            });
            none.hidden = words.length === 0 || matches > 0;
            list.hidden = words.length === 0;
        };

        input.addEventListener('input', filter);
        input.addEventListener('focus', filter);
        // Enter or the arrow button opens the first match
        input.form.addEventListener('submit', (event) => {
            filter();
            const first = list.querySelector('li:not([hidden]) a');
            if (!first) return;
            event.preventDefault();
            window.location.href = first.href;
        });
        document.addEventListener('click', (event) => {
            if (!event.target.closest('.service-finder')) list.hidden = true;
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') list.hidden = true;
        });
    })();
</script>
