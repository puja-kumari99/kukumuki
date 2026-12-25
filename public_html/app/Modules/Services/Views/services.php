<section class="page-intro">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow__line"></span> What we do</p>
        <h1>Business support for <em>the next stage.</em></h1>
        <p>From getting the foundations in place to improving financial visibility, find the support that fits your current business need.</p>
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><span>/</span><span aria-current="page">Services</span></nav>
    </div>
</section>

<?php
$categories = \Modules\Services\Models\ServiceContent::categories();
$bySlug = array_column($services, null, 'slug');
?>
<nav class="svc-cats" aria-label="Service categories">
    <div class="container svc-cats__list">
        <?php foreach ($categories as $key => $category): ?>
            <a href="#<?= $key ?>"><i class="bi <?= $category['icon'] ?>" aria-hidden="true"></i> <?= esc($category['title']) ?></a>
        <?php endforeach; ?>
    </div>
</nav>

<section class="section section--services-list">
    <div class="container">
        <?php foreach ($categories as $key => $category): ?>
            <div class="svc-group" id="<?= $key ?>">
                <h2><?= esc($category['title']) ?></h2>
                <p class="svc-group__text"><?= esc($category['text']) ?></p>
                <div class="svc-group__grid">
                    <?php foreach ($category['slugs'] as $slug): $srv = $bySlug[$slug]; ?>
                        <article class="svc-card">
                            <span class="svc-card__icon" aria-hidden="true"><i class="bi <?= esc($srv['icon'], 'attr') ?>"></i></span>
                            <h3><?= esc($srv['title']) ?></h3>
                            <ul>
                                <?php foreach (array_slice($srv['features'], 0, 4) as $feature): ?>
                                    <li><i class="bi bi-check-lg" aria-hidden="true"></i> <?= esc($feature) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="svc-card__actions">
                                <a class="button button--small" href="<?= site_url('services/' . $slug) ?>" aria-label="View <?= esc($srv['title'], 'attr') ?>">View details <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                                <a class="text-link" href="<?= site_url('contact') ?>" data-bs-toggle="modal" data-bs-target="#qteModal" data-service="<?= esc($srv['title'], 'attr') ?>">Get a callback</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section--soft">
    <div class="container service-callout">
        <div>
            <p class="eyebrow"><span class="eyebrow__line"></span> Not sure where to start?</p>
            <h2>Tell us what you’re working through.</h2>
        </div>
        <a class="button" href="<?= site_url('contact') ?>">Talk to Kukumuki <i class="bi bi-arrow-up-right"></i></a>
    </div>
</section>

<section class="section">
    <div class="container long-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> Choosing the right support</p>
        <h2>Start with the requirement, <em>not with a package.</em></h2>
        <p>The appropriate service depends on the stage of the business and the question that needs to be answered. A founder opening a first entity may need incorporation guidance and an initial compliance checklist. An established company may need a reliable close of accounts, GST reconciliation or a monthly payroll process. A family-owned or growing business may need projection, funding and senior financial review.</p>
        <p>These requirements often overlap. A GST answer may reveal an accounting gap. A payroll process may expose deductions or salary records that need correction. Funding discussions may depend on management accounts that have not been reconciled. It helps to look at the connected information instead of treating each task as independent.</p>

        <h3>Registration and setup</h3>
        <p>Business structure affects ownership, liability, reporting and tax administration. The decision should consider the people involved, the expected activity, location, financing method and future plans. Kukumuki helps organise that discussion and coordinate the relevant incorporation or registration steps where the selected structure is suitable.</p>
        <p>Setup also includes practical processes. A business may need an accounting system, a document filing routine, GST or income-tax records and a clear position on responsibilities. These details do not need to be solved in one day, but they should be visible from the beginning.</p>

        <h3>Tax and accounting support</h3>
        <p>GST and income-tax work depend on records that are timely and consistent with the business’s books. Kukumuki can review the information, organise the required support and coordinate filing or notice work within the agreed scope. This does not remove the need for the client to understand the position or approve information before submission.</p>
        <p>Accounting and bookkeeping make the rest of the financial picture usable. Bank reconciliations, ledgers, receivables and payables should not be left until the end of the year as an exercise in reconstruction. Regular review gives the owner earlier warning of cash and reporting issues.</p>

        <h3>Planning, funding and financial oversight</h3>
        <p>Financial planning uses assumptions about revenue, costs, working capital and timing. Those assumptions should be stated, tested and updated as actual results arrive. A polished forecast is not useful if it uses unsupported revenue growth or ignores the period when a project must pay suppliers before collecting from customers.</p>
        <p>Funding support should start with the purpose of the money, the amount needed and the ability to meet repayment or investor expectations. Project feasibility, financial projections and due diligence records can then be prepared around that purpose. CFO support adds a continuing view of reporting, profitability, cash, controls and management decisions.</p>

        <h3>MSME and payroll requirements</h3>
        <p>An MSME or Udyam registration may be relevant to an eligible enterprise, but the business should understand what information and records are connected to it. Registration is a record in the wider formalisation process, not a substitute for tax, labour or finance planning.</p>
        <p>Payroll needs a clear monthly source of employee information, salary inputs, deductions, adjustments and approvals. The process should connect to accounting and the applicable reporting responsibilities. A recurring checklist is usually more reliable than asking a manager to repeat a sequence of checks from memory.</p>

        <h3>What to provide at the beginning</h3>
        <div class="content-columns">
            <div>
                <p>For a consultation, provide:</p>
                <ul>
                    <li>A short description of the business and activity</li>
                    <li>The specific decision or pending matter</li>
                    <li>The deadline or reporting period involved</li>
                    <li>Known notices, contracts or authorities</li>
                    <li>Existing ledgers, projections or registration records</li>
                </ul>
            </div>
            <div>
                <p>Before work starts, confirm:</p>
                <ul>
                    <li>What work is included in the scope</li>
                    <li>Who supplies and approves each record</li>
                    <li>Which fees are government, third party or professional</li>
                    <li>What dependencies could affect timing</li>
                    <li>How the final output will be reviewed</li>
                </ul>
            </div>
        </div>

        <h3>A sensible first step</h3>
        <p>Contact Kukumuki with the problem in plain language. It is not necessary to know the exact service name before the first conversation. Explain what is happening, what outcome is needed and what date matters. The relevant service can then be identified and checked against the records available.</p>
        <p>The consultation process should also make limitations clear. Kukumuki may need to coordinate with an auditor, banker, advocate or other qualified professional. Government processing times and third-party responses are outside the business’s control. A realistic scope and clear communication help manage both matters.</p>
    </div>
</section>
