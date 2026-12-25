<?php
/** What We Do: the areas of work, grouped by what a business is trying to get done. */
$services = [];
foreach ((new \Modules\Services\Models\ServiceModel())->getAll() as $item) {
    $services[$item['slug']] = $item;
}
$groups = [
    ['Start a business', 'Choose a structure and get the first registrations in order.', ['business-registration', 'msme-udyam'], 'You have an idea, a partner or a first customer, and need to set things up properly.'],
    ['Stay on top of filings', 'Keep GST and income tax work tied to your records.', ['gst-registration', 'income-tax-itr'], 'Returns are due, figures don’t match, or a notice has arrived.'],
    ['Keep the books straight', 'Record, reconcile and pay people on a routine.', ['accounting-bookkeeping', 'payroll'], 'Month-end takes too long, or salary records are scattered.'],
    ['Plan, fund and grow', 'Turn plans into numbers and prepare for lenders or investors.', ['financial-planning-business-strategy', 'project-finance', 'cfo-services'], 'You are expanding, raising money, or need regular financial review.'],
];
?>
<section class="page-intro">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow__line"></span> What we do</p>
        <h1>Consulting work for <em>every business stage.</em></h1>
        <p>Registration, tax, accounts, payroll and finance support from our Hyderabad office, in person or remotely.</p>
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><span>/</span><span aria-current="page">What We Do</span></nav>
    </div>
</section>

<section class="section">
    <div class="container long-copy home-copy home-copy--wide">
        <p class="eyebrow"><span class="eyebrow__line"></span> Four kinds of work</p>
        <h2>Start with what you’re <em>trying to get done.</em></h2>
        <p>Most owners don’t think in service names. They think, “I need to open a company” or “the bank wants my accounts”. So here is our work grouped that way. Pick the closest one and open the service for details.</p>

        <div class="work-groups">
            <?php foreach ($groups as $index => [$title, $summary, $slugs, $when]): ?>
                <article class="work-group">
                    <span class="work-group__number"><?= sprintf('%02d', $index + 1) ?></span>
                    <h3><?= esc($title) ?></h3>
                    <p><?= esc($summary) ?></p>
                    <p><strong>Come to us when:</strong> <?= esc($when) ?></p>
                    <ul>
                        <?php foreach ($slugs as $slug): ?>
                            <li><a href="<?= site_url('services/' . $slug) ?>"><i class="bi <?= esc($services[$slug]['icon'], 'attr') ?>" aria-hidden="true"></i> <?= esc($services[$slug]['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--soft section--table">
    <div class="container long-copy home-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> One-time or regular</p>
        <h2>How often is <em>the work needed?</em></h2>
        <p>The same service can be a single task for one business and a monthly routine for another.</p>
        <div class="copy-table">
            <table>
                <thead><tr><th scope="col">Type of work</th><th scope="col">Examples</th><th scope="col">What you share</th></tr></thead>
                <tbody>
                    <tr><td>One-time</td><td>Company registration, GST registration, a project report</td><td>Identity, premises and business documents</td></tr>
                    <tr><td>Monthly or periodic</td><td>Bookkeeping, GST returns, payroll</td><td>Invoices, bank statements and changes during the period</td></tr>
                    <tr><td>Yearly</td><td>Income tax return, year-end accounts review</td><td>Financial records, tax certificates and earlier returns</td></tr>
                    <tr><td>When something comes up</td><td>A department notice, a loan requirement, a structure change</td><td>The notice or request, its date and related records</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section">
    <div class="container long-copy home-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> Clear limits</p>
        <h2>What sits <em>outside our scope.</em></h2>
        <p>Some matters need a separately qualified professional. Statutory audit, legal opinions, drafting of deeds and court or tribunal representation are examples. We’ll tell you when your case reaches that point, so you can arrange the right person.</p>
        <p>Approvals from government departments, banks and investors are their decisions. We prepare and coordinate the agreed work, but we don’t promise an outcome.</p>
        <p>Want to know how an assignment runs? See <a href="<?= site_url('how-we-work') ?>">how we work</a>.</p>
    </div>
</section>

<?= view('Modules\Home\Views\why_choose_widget') ?>
