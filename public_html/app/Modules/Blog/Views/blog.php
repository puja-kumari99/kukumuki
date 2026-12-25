<section class="page-intro">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow__line"></span> Kukumuki blog</p>
        <h1>Business <em>blog.</em></h1>
        <p>Practical articles on registration, GST, accounting and financial planning.</p>
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><span>/</span><span aria-current="page">Blog</span></nav>
    </div>
</section>

<?php if (empty($blogs)): ?>
<section class="section section--soft">
    <div class="container long-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> How to use these resources</p>
        <h2>Find the next practical step for <em>your business.</em></h2>
        <p>A resource is most useful when it connects to a real decision. Before choosing a topic, identify whether the need is to register or change a business, meet a tax and accounting obligation, organise people and payroll, prepare for funding or improve the way management receives financial information.</p>
        <p>The business may also be dealing with more than one of these needs at once. For example, an application for project finance may require updated accounts and projections. An expansion may create GST and payroll questions. A tax notice may reveal that invoices and ledgers need to be reconciled. These links matter in practice.</p>

        <h3>For registration and setup</h3>
        <p>Use the registration resource if the business has not yet selected or completed a structure, or if ownership, activity or location details need to be organised. It is useful to review the purpose of the entity, the people involved and the future compliance position before finalising a route.</p>
        <p>Record any existing PAN, TAN, GST, Udyam or incorporation information before starting. This prevents duplication and helps identify whether the work is a first registration or an amendment to an existing record.</p>

        <h3>For GST and tax</h3>
        <p>Use tax and GST resources when the immediate question concerns registration, return information, reconciliation, notices or records. Keep a clear record of the period, transactions and authority involved. A notice or query should not be answered from memory when the source documents are available for review.</p>
        <p>Tax work should link to the accounting records. A sales or purchase register may need to be reviewed against ledgers and statements. Kukumuki can coordinate the agreed work and identify when a separate tax or legal opinion is required.</p>

        <h3>For accounting and financial control</h3>
        <p>Use accounting resources when the business needs a dependable view of sales, expenses, cash, receivables, payables or profitability. Management accounts are not only a year-end exercise. Regular reconciliations allow a business to detect missing entries and cash differences earlier.</p>
        <p>State the reporting period and whether the information is needed for tax, management, lender or investor purposes. The same underlying accounts may require different levels of review or presentation.</p>

        <h3>For finance and growth</h3>
        <p>Use financial planning resources if the business is setting budgets, adding a project, considering expansion or preparing a funding request. Begin with a clear use of funds, a reasonable timeline and the records already available.</p>
        <p>Project finance and CFO work can include many assumptions. Those assumptions should be visible so that management can understand the effect of delayed collections, supplier payments, interest, payroll or unexpected costs.</p>

        <h3>For payroll and MSME matters</h3>
        <p>Use payroll resources for recurring employee records, salary inputs and management review. Use MSME/Udyam resources where a proposed or existing enterprise needs to review registration information and the records connected to it.</p>
        <p>Neither topic should be handled by copying a prior file without checking its current details. Employee data, enterprise information and reporting periods should be current before work proceeds.</p>

        <h2>Questions to carry into a consultation</h2>
        <ul>
            <li>What exact decision or deadline is being addressed?</li>
            <li>What records already exist?</li>
            <li>Who has responsibility for approval?</li>
            <li>Which authority, lender or third party is involved?</li>
            <li>What result should the business have when the work is complete?</li>
        </ul>
        <p>Answering these questions makes a resource useful rather than simply informative. It also helps Kukumuki confirm whether a listed service, an existing adviser or a separate specialist should lead the next step.</p>
    </div>
</section>
<?php endif; ?>

<section class="section section--insights">
    <div class="container insight-layout">
        <div>
            <?php if (!empty($blogs)): ?>
                <div class="insight-grid">
                    <?php foreach ($blogs as $b):
                        $slug = !empty($b->slug) ? $b->slug : $b->b_id;
                        $link = site_url('blog/' . $slug);
                        $dateStr = !empty($b->date) ? $b->date : (!empty($b->timestamp) ? date('M d, Y', strtotime($b->timestamp)) : '');
                        $imgSrc = blog_image_url($b->image) ?: base_url('assets/images/financial-planning-slider-640.webp');
                    ?>
                        <article class="insight-card">
                            <a class="insight-card__image" href="<?= esc($link) ?>">
                                <img src="<?= esc($imgSrc) ?>" alt="<?= esc($b->title ?? '') ?>" width="640" height="480" loading="lazy" decoding="async">
                            </a>
                            <div class="insight-card__body">
                                <?php if ($dateStr !== ''): ?><time><?= esc($dateStr) ?></time><?php endif; ?>
                                <h2><a href="<?= esc($link) ?>"><?= esc($b->title ?? '') ?></a></h2>
                                <p><?= esc(mb_substr(trim(strip_tags($b->description ?? '')), 0, 150)) ?>…</p>
                                <a class="text-link" href="<?= esc($link) ?>">Read article <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if ($total > $per_page): ?>
                    <nav class="insight-pagination" aria-label="Insights pages">
                        <?php
                        $totalPages = (int) ceil($total / $per_page);
                        $currentPage = (int) floor($offset / $per_page) + 1;
                        for ($i = 1; $i <= $totalPages; $i++):
                        ?>
                            <a class="<?= $i === $currentPage ? 'is-current' : '' ?>" href="<?= site_url('blog') . ($i > 1 ? '?page=' . $i : '') ?>" aria-current="<?= $i === $currentPage ? 'page' : 'false' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="insight-empty">
                    <p class="eyebrow"><span class="eyebrow__line"></span> Find the right starting point</p>
                    <h2>What does your business need to work through?</h2>
                    <p>Explore a service area or bring your question to a consultation.</p>
                    <div class="resource-links">
                        <a href="<?= site_url('services/business-registration') ?>">Setting up a business <i class="bi bi-arrow-up-right"></i></a>
                        <a href="<?= site_url('services/gst-registration') ?>">GST records and compliance <i class="bi bi-arrow-up-right"></i></a>
                        <a href="<?= site_url('services/financial-planning-business-strategy') ?>">Planning finances and growth <i class="bi bi-arrow-up-right"></i></a>
                        <a href="<?= site_url('faqs') ?>">Common questions <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <aside class="insight-aside">
            <p class="eyebrow"><span class="eyebrow__line"></span> Need a starting point?</p>
            <h2>Start with the question your business needs to answer.</h2>
            <p>Share the context and we’ll help identify the relevant service or next step.</p>
            <div class="insight-aside__contact">
                <a class="text-link" href="<?= site_url('contact') ?>">Start a conversation <i class="bi bi-arrow-right"></i></a>
            </div>
        </aside>
    </div>
</section>
