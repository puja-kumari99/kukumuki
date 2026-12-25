<section class="page-intro page-intro--contact">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow__line"></span> Contact Kukumuki</p>
        <h1>Let’s talk about <em>your business.</em></h1>
        <p>Tell us what you’re starting, sorting out or planning. We’ll begin with the details that matter to your requirement.</p>
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><span>/</span><span aria-current="page">Contact</span></nav>
    </div>
</section>

<section class="section section--contact">
    <div class="container contact-grid">
        <div class="contact-form-panel">
            <p class="eyebrow"><span class="eyebrow__line"></span> Consultation request</p>
            <h2>What would you like to work through?</h2>
            <p class="contact-form-panel__intro">Share a few details. We’ll use them to understand your requirement before getting in touch.</p>

            <?php if (!empty($success)): ?>
                <div class="form-alert form-alert--success" role="status"><?= esc($success) ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="form-alert form-alert--error" role="alert"><?= esc($error) ?></div>
            <?php endif; ?>

            <?= view('Modules\Contacts\Views\form_contact') ?>

            <p class="contact-whatsapp">Prefer WhatsApp? <a href="<?= esc($whatsapphtml ?? 'https://wa.me/919281402235') ?>" target="_blank" rel="noopener noreferrer">Message Kukumuki <i class="bi bi-arrow-up-right"></i></a></p>
        </div>

        <aside class="contact-details">
            <div class="contact-detail-block">
                <span class="contact-detail-block__label">Direct contact</span>
                <h2>Start with a conversation.</h2>
                <p>Explain what you’re building, fixing, registering, financing or planning.</p>
                <a class="contact-phone" href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><?= esc(site_contact('phone')) ?> <i class="bi bi-arrow-up-right"></i></a>
            </div>
            <div class="contact-detail-block">
                <span class="contact-detail-block__label">Hyderabad office</span>
                <address><?= esc($address ?? '') ?></address>
                <a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($address ?? '') ?>" target="_blank" rel="noopener noreferrer">Open location in Google Maps <i class="bi bi-arrow-up-right"></i></a>
            </div>
            <div class="contact-detail-note">
                <span>01 / 02</span>
                <p>In-person conversations in Hyderabad. Remote support for businesses in other locations.</p>
            </div>
        </aside>
    </div>
</section>

<section class="section section--soft">
    <div class="container long-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> Before you contact us</p>
        <h2>A short, clear request gets the <em>right conversation.</em></h2>
        <p>A consultation is most useful when the business explains what has happened, what needs to be completed and when the action is needed. You do not need to know the exact legal or accounting term. A plain description is a good start.</p>

        <h3>Describe the business</h3>
        <p>Mention the type of activity, whether the entity is proposed or already operating, and the location from which work is managed. A trading, service or project-based business can have different records and compliance requirements. The stage of the business is useful context for choosing a suitable scope.</p>

        <h3>Describe the issue or objective</h3>
        <p>Examples include a first company registration, GST amendment, income-tax return, monthly bookkeeping requirement, payroll issue, cash-flow concern, funding application or management report. The more specific the objective, the easier it is to identify the documents and decision points.</p>

        <h3>Include the date that matters</h3>
        <p>Due dates may apply to filings, contracts, tender submissions or funding processes. Knowing the date helps Kukumuki identify an immediate priority. It does not create a guarantee that government or third-party work will be completed before a deadline.</p>

        <h3>State what has already been done</h3>
        <p>Tell us if a registration is pending, an accountant has prepared draft accounts, a notice has been received or a bank is requesting documents. This prevents the consultation from beginning with work that has already happened and helps locate the actual gap.</p>

        <div class="content-callout">
            <h3>Do not send sensitive credentials</h3>
            <p>The initial form needs only a name, mobile number and a summary of the requirement. Do not enter passwords, OTPs, card details or complete banking credentials. Kukumuki can confirm the proper way to exchange documents after the scope is discussed.</p>
        </div>

        <h2>What happens after you make contact</h2>
        <ol>
            <li><strong>The requirement is reviewed.</strong> The first check is whether it matches one of the listed services or needs a separate professional discussion.</li>
            <li><strong>The relevant documents are identified.</strong> Kukumuki confirms what is needed instead of asking for an unnecessarily broad set of files.</li>
            <li><strong>The scope is discussed.</strong> This includes the work included, responsibilities, dependencies and any separate fees.</li>
            <li><strong>The work is coordinated.</strong> Progress is based on the agreed records and review steps.</li>
        </ol>

        <h3>For a Hyderabad meeting</h3>
        <p>The office is at MIG-76, D R Colony-1, KPHB Colony, beside GHMC NTR Park, JNTU, Hyderabad, Telangana 500072. A meeting is more useful when the subject and required documents are confirmed first. This is especially important for registration, notice or finance matters where a source document may need review.</p>

        <h3>For remote support</h3>
        <p>Where the service can be handled remotely, the initial review can take place by phone or document exchange. Confirm the location of the business and the relevant authority or platform when making the request. Some work may still require an original signature, local professional, bank process or in-person approval.</p>

        <h3>After the discussion</h3>
        <p>The outcome should be clear. The business should know the next document or decision required, who is responsible for it and the approximate sequence of work. If the matter needs a different adviser or a formal legal or tax opinion, that should be stated rather than assumed under the consulting scope.</p>
    </div>
</section>
