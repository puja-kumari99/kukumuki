<!-- Home Page: sections are ordered around the search "Business Consultants in India" -->

<!-- 2. Direct answer: who, where, what -->
<section class="section section--intro">
    <div class="container intro-grid">
    <div class="long-copy home-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> About the work</p>
        <h2>Business consulting for <em>companies across India.</em></h2>
        <p>Kukumuki Business Consulting Pvt. Ltd. works from KPHB Colony, near JNTU. We help founders, proprietors and management teams with company registration, GST, income tax, accounting, payroll, project finance and CFO support.</p>
        <p>Most business problems don't arrive one at a time. You apply for a loan and the bank asks for accounts that aren't up to date. You file a GST return and the figures don't match your books. You hire your first few employees and salary records start living in three different spreadsheets. So we look at the connected records before suggesting what to do.</p>
        <p>You don't need to know the name of the service before you call. Tell us what's happening, what you want to get done and which date matters. We'll work out the scope from there.</p>
        <p><a class="text-link" href="<?= site_url('contact') ?>">Request a consultation <i class="bi bi-arrow-right"></i></a></p>
    </div>
    <aside class="intro-card" aria-label="Contact Kukumuki">
        <p class="intro-card__label">Talk to our team</p>
        <a class="intro-card__phone" href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><?= esc(site_contact('phone')) ?></a>
        <ul>
            <li><i class="bi bi-geo-alt"></i> KPHB Colony, beside GHMC NTR Park, JNTU</li>
            <li><i class="bi bi-laptop"></i> In-person and remote support</li>
            <li><i class="bi bi-clipboard-check"></i> Scope discussed before work starts</li>
        </ul>
        <a class="button button--full" href="<?= site_url('contact') ?>">Request a consultation <i class="bi bi-arrow-up-right"></i></a>
        <a class="button button--ghost button--full" href="<?= esc(site_contact('wa_url'), 'attr') ?>" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp"></i> Message on WhatsApp</a>
    </aside>
    </div>
</section>

<!-- 3. All services -->
<?= view('Modules\Home\Views\service_widget', ['services' => $services]) ?>

<!-- 4. Situation to service -->
<?= view('Modules\Home\Views\sections\which_service') ?>

<!-- 5. Detail -->
<section class="section section--detail">
    <div class="container detail-grid">
    <aside class="detail-aside">
        <nav class="detail-nav" aria-label="Topics in this section">
            <p>On this topic</p>
            <a href="#registration"><i class="bi bi-building-add" aria-hidden="true"></i> Registration and setup</a>
            <a href="#tax"><i class="bi bi-receipt-cutoff" aria-hidden="true"></i> GST and income tax</a>
            <a href="#accounts"><i class="bi bi-journal-bookmark" aria-hidden="true"></i> Accounting and payroll</a>
            <a href="#finance"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i> Finance and CFO support</a>
            <a href="#msme"><i class="bi bi-shop" aria-hidden="true"></i> MSME and Udyam</a>
        </nav>
    </aside>
    <div class="long-copy home-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> The work in detail</p>
        <h2>What a business consultant <em>helps you with.</em></h2>
        <p>A business consultant helps you understand what needs to be done, which records are needed and who has to act next. The actual work differs a lot between a two-person service firm and a private limited company with staff, stock and bank loans.</p>
        <p>We start by making the question specific. "We need GST help" could mean a new registration, an amendment, a pending return, a mismatch or a notice. "We need funding" could mean a term loan, an overdraft or investor capital. Each one calls for different papers and a different plan.</p>

        <article class="detail-block" id="registration">
            <span class="detail-block__icon" aria-hidden="true"><i class="bi bi-building-add"></i></span>
            <h3>Business registration and setup</h3>
        <p>The structure you choose affects ownership, liability, tax, yearly filings and how easily you can add a partner or investor later. A sole proprietorship is simple to run. A partnership or LLP suits people sharing ownership. A private limited company has more formal filings but is often preferred when outside investment is planned.</p>
        <p>Registration is only the first part. After it, you may need a bank account, a GST position, an accounting system and a file for statutory records. Our <a href="<?= site_url('services/business-registration') ?>">business registration service</a> covers private limited, LLP, OPC, partnership, proprietorship and Section 8 structures, with coordination for branch, liaison, project office and subsidiary cases. Company and LLP filings are made on the <a href="https://www.mca.gov.in/" target="_blank" rel="noopener noreferrer">MCA portal</a>.</p>
        </article>

        <article class="detail-block" id="tax">
            <span class="detail-block__icon" aria-hidden="true"><i class="bi bi-receipt-cutoff"></i></span>
            <h3>GST and income tax</h3>
        <p>GST work depends on your business activity, place of supply, turnover and any existing registration. We help with registration, amendments, return filing, book-to-return reconciliation, input tax credit workflows and replies to departmental communication. A reconciliation often brings up purchase invoices missing from the books, or credit that doesn't match the return data. Better to find that early than during a notice. You can check registration and return status on the <a href="https://www.gst.gov.in/" target="_blank" rel="noopener noreferrer">GST portal</a>.</p>
        <p>For <a href="<?= site_url('services/income-tax-itr') ?>">income tax and ITR work</a>, we first arrange income, deductions, capital entries and last year's position. Then the return or computation is prepared. If you've received a notice, share the full document and its response date. Don't rely on a screenshot of one page. Where separate statutory representation is needed, we'll tell you. Filings and notices appear on the <a href="https://www.incometax.gov.in/" target="_blank" rel="noopener noreferrer">income tax e-filing portal</a>.</p>
        </article>

        <article class="detail-block" id="accounts">
            <span class="detail-block__icon" aria-hidden="true"><i class="bi bi-journal-bookmark"></i></span>
            <h3>Accounting, bookkeeping and payroll</h3>
        <p>Good books tell you what you've earned, what you owe and who owes you. Our <a href="<?= site_url('services/accounting-bookkeeping') ?>">accounting and bookkeeping</a> support includes transaction entry, ledger organisation, bank reconciliation and tracking of receivables and payables. We can work with Zoho Books, Tally, QuickBooks or Xero, depending on what you already use.</p>
        <p>Open differences should stay visible as open items. They shouldn't be hidden with a temporary journal entry just to make the report look closed.</p>
        <p><a href="<?= site_url('services/payroll') ?>">Payroll</a> needs the same discipline every month: who joined, who left, what changed in salary, which deductions apply and who approves the final sheet. We help set up that routine and connect it with your accounts.</p>
        </article>

        <article class="detail-block" id="finance">
            <span class="detail-block__icon" aria-hidden="true"><i class="bi bi-graph-up-arrow"></i></span>
            <h3>Financial planning, funding and CFO support</h3>
        <p><a href="<?= site_url('services/financial-planning-business-strategy') ?>">Financial planning</a> turns your assumptions into numbers you can test. How much will you sell? What does each sale cost? When will customers pay, and when must you pay suppliers? A new branch may bring more revenue, but rent and salaries start before the sales do. The plan should show that gap.</p>
        <p>For <a href="<?= site_url('services/project-finance') ?>">project finance</a>, we help with feasibility inputs, cost and revenue projections, cash-flow statements and lender or investor documents. We mark which figures come from quotations or contracts and which are estimates. The bank or investor takes the funding decision, so no consultant should promise approval.</p>
        <p>Companies that need regular financial oversight can look at our <a href="<?= site_url('services/cfo-services') ?>">virtual CFO services</a>, available remotely or on-site. This covers management reports, profitability review, working capital, budgets and coordination with accountants and auditors.</p>
        </article>

        <article class="detail-block" id="msme">
            <span class="detail-block__icon" aria-hidden="true"><i class="bi bi-shop"></i></span>
            <h3>MSME and Udyam registration</h3>
        <p>If your enterprise is eligible, we can guide you through <a href="<?= site_url('services/msme-udyam') ?>">Udyam registration</a> and check that the details match your current records. The government doesn't charge a fee for registration on the official <a href="https://udyamregistration.gov.in/" target="_blank" rel="noopener noreferrer">Udyam portal</a>. A consultant's charge, if any, is for help with the work. And registration on its own doesn't guarantee a loan or replace tax compliance.</p>
        </article>
    </div>
    </div>
</section>

<!-- 6. Process -->
<?= view('Modules\Home\Views\about_widget') ?>

<!-- 7. Documents -->
<?= view('Modules\Home\Views\sections\documents') ?>

<!-- 8. Fees -->
<?= view('Modules\Home\Views\sections\fees') ?>

<!-- 9. Reviews -->
<?= view('Modules\Home\Views\reviews_widget') ?>

<!-- 10. Office and local information -->
<?= view('Modules\Home\Views\sections\office') ?>

<!-- 11. How to choose -->
<?= view('Modules\Home\Views\sections\choose') ?>

<!-- 12. FAQs -->
<section class="section section--soft section--faqs">
    <div class="container faq-grid long-copy home-copy">
        <div class="faq-grid__intro">
        <p class="eyebrow"><span class="eyebrow__line"></span> Common questions</p>
        <h2>Frequently asked <em>questions.</em></h2>

        <p>Didn't find your question? <a href="<?= site_url('contact') ?>">Ask us directly</a>.</p>
        </div>

        <div class="service-faq-list">
            <details class="service-faq" open>
                <summary><h3>What does a business consultant in India do?</h3></summary>
                <p>A consultant studies your requirement and records, then helps with the agreed work. At Kukumuki that includes registration, GST, income tax, accounting, payroll, financial planning, funding documents and CFO support.</p>
            </details>
            <details class="service-faq">
                <summary><h3>How much do business consulting services cost?</h3></summary>
                <p>It depends on the type of work, volume, condition of records and deadline. Share your requirement and ask for the scope and fee before work begins, with government charges listed separately.</p>
            </details>
            <details class="service-faq">
                <summary><h3>Do you help new businesses and startups?</h3></summary>
                <p>Yes. A new business may need help choosing a structure, registering it and setting up GST and accounting. Running businesses usually come for filings, books, payroll, funding or financial reports.</p>
            </details>
            <details class="service-faq">
                <summary><h3>Can I discuss more than one problem in the same consultation?</h3></summary>
                <p>Yes. Tell us all of them. We'll separate the urgent matter from supporting work, so you can see what comes first.</p>
            </details>
            <details class="service-faq">
                <summary><h3>Can you work with my existing accountant or accounting software?</h3></summary>
                <p>The scope can be planned around your current setup. We support Zoho Books, Tally, QuickBooks and Xero where relevant, and CFO work often involves coordinating with in-house accountants or auditors.</p>
            </details>
            <details class="service-faq">
                <summary><h3>Can you guarantee a registration, refund or loan?</h3></summary>
                <p>No. Government departments, banks and investors take those decisions. We can prepare and coordinate the agreed work and tell you what information is still missing.</p>
            </details>
            <details class="service-faq">
                <summary><h3>What should I write in the enquiry form?</h3></summary>
                <p>Your name, mobile number, type of business, the problem and any date that matters. A few clear lines are enough. You can <a href="<?= site_url('contact') ?>">send your enquiry here</a>.</p>
            </details>
        </div>
    </div>
</section>

<!-- 13. Final call to action -->
<?= view('Modules\Home\Views\why_choose_widget') ?>
