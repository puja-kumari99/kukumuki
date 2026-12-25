<?php
$faqs = [
    [
        'question' => 'What kinds of businesses do you work with?',
        'answer' => 'Kukumuki supports founders, businesses and organisations with setup, compliance, accounting, financial planning and growth-related requirements. The right service depends on your situation.',
    ],
    [
        'question' => 'Can I discuss my requirement before choosing a service?',
        'answer' => 'Yes. Start with a short description of the business and the decision or issue you are working through. The first conversation helps identify the relevant service and information needed.',
    ],
    [
        'question' => 'Do you provide support outside Hyderabad?',
        'answer' => 'Kukumuki is based in Hyderabad and provides remote support for business requirements in other locations. The working arrangement depends on the scope of the engagement.',
    ],
    [
        'question' => 'What documents should I bring to a consultation?',
        'answer' => 'It depends on the question. You can describe the requirement first; we’ll let you know which records or documents are relevant. Don’t send passwords or banking credentials.',
    ],
    [
        'question' => 'Can you help with GST or income-tax notices?',
        'answer' => 'Kukumuki lists GST notice support and income-tax notice coordination among its services. The appropriate scope, required records and any professional representation are discussed for each matter.',
    ],
    [
        'question' => 'How do I get started?',
        'answer' => 'Call ' . site_contact('phone') . ' or send a consultation request through the contact page. Include a short note about your business and what you need help with.',
    ],
];
?>
<section class="page-intro">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow__line"></span> Useful information</p>
        <h1>Questions businesses <em>often ask.</em></h1>
        <p>A few practical details about working with Kukumuki Business Consulting.</p>
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><span>/</span><span aria-current="page">FAQs</span></nav>
    </div>
</section>

<section class="section section--faq">
    <div class="container faq-list">
        <?php foreach ($faqs as $index => $faq): ?>
            <article class="faq-item">
                <span><?= sprintf('%02d', $index + 1) ?></span>
                <div>
                    <h2><?= esc($faq['question']) ?></h2>
                    <p><?= esc($faq['answer']) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
        <a class="button" href="<?= site_url('contact') ?>">Ask us about your requirement <i class="bi bi-arrow-up-right"></i></a>
    </div>
</section>

<section class="section section--soft">
    <div class="container long-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> Before a consultation</p>
        <h2>Useful answers, <em>with the right context.</em></h2>
        <p>Many business questions have an answer that depends on facts. GST treatment depends on the transaction and place of supply, for example; the right entity structure depends on ownership and operating plans. A general answer is a starting point, but it should not be treated as the final decision for a specific business.</p>

        <h3>What should I send through the contact form?</h3>
        <p>Send your name, mobile number and a short description of the requirement. Include whether the request concerns a new business, an existing company, GST, income tax, accounts, payroll, planning or funding. If a deadline applies, state it. Do not send passwords, OTPs or full bank credentials.</p>

        <h3>How do you decide the documents needed?</h3>
        <p>The document list follows the assignment. A registration request may need identity and address records. GST work may need prior registrations, returns or transaction data. Accounts may need bank and ledger records. Funding may need projections, contracts and existing finance terms. Kukumuki should explain why a document is needed before requesting it.</p>

        <h3>Can you guarantee a government registration or approval?</h3>
        <p>Government processing and approval depend on the relevant authority and the information submitted. A consultant can prepare and coordinate the agreed work, but it should not promise an approval or processing time outside its control. Rejection, query or clarification reasons should be reviewed and handled according to the record and applicable procedure.</p>

        <h3>What if I already have an accountant or auditor?</h3>
        <p>Existing advisers can continue to lead their area of responsibility. Kukumuki can coordinate around their work where the agreed scope involves planning, documentation or management support. Clear responsibility prevents conflicting instructions and reduces duplicate document requests.</p>

        <h3>How should fees be confirmed?</h3>
        <p>Fees should be confirmed for the specific scope, number of records, reporting period, review level and third-party requirements. Government charges or separate professional fees should not be assumed to be included unless they are stated. Additional work should be discussed before it is performed.</p>

        <h3>Can an engagement use remote document review?</h3>
        <p>Remote review is suitable for many planning and compliance tasks. The working method should identify how files are shared, who approves them and how any issue is communicated. In-person meetings can be arranged in Hyderabad where the work or approval process requires it.</p>

        <h3>How quickly can work begin?</h3>
        <p>Start timing depends on a document review and the availability of the information needed. Some work can begin once the scope is clear; matters with statutory due dates or authority submissions may require earlier review. The first conversation should identify the deadline and any constraint.</p>

        <h3>How are incomplete records handled?</h3>
        <p>Incomplete or inconsistent records should be listed. Depending on the assignment, Kukumuki may request corrected source documents, limit work to a preliminary review or identify additional professional input. Unsupported conclusions should not be presented as complete results.</p>

        <h3>What details are confidential?</h3>
        <p>Business records, contact details and documents should be treated as confidential. The website form should be used for non-sensitive initial details only. Once a requirement is confirmed, agree on a suitable method for exchanging the documents needed for work.</p>

        <h2>Preparing for the discussion</h2>
        <ol>
            <li><strong>Write one sentence about the need.</strong> For example: “We need GST registration before a new sales process begins.”</li>
            <li><strong>Add the business stage.</strong> Explain whether the business is proposed, newly incorporated or already operating.</li>
            <li><strong>Add the deadline.</strong> Include a filing period, tender date, loan timeline or notice response date.</li>
            <li><strong>List what is already available.</strong> It is useful to know whether PAN, incorporation, bank, invoice or accounting records exist.</li>
            <li><strong>State the preferred contact method.</strong> Confirm whether a phone, WhatsApp or in-person conversation is suitable.</li>
        </ol>
        <p>These details give a consultation an immediate purpose and help avoid sending requests or documents that are not yet relevant.</p>
    </div>
</section>
