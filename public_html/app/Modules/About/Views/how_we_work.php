<?php /** How We Work: the steps of an engagement and what each side does. */ ?>
<section class="page-intro">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow__line"></span> How we work</p>
        <h1>From first call to <em>finished work.</em></h1>
        <p>What happens at each step, what we need from you and what you receive.</p>
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><span>/</span><span aria-current="page">How We Work</span></nav>
    </div>
</section>

<section class="section">
    <div class="container long-copy home-copy home-copy--wide">
        <p class="eyebrow"><span class="eyebrow__line"></span> Five steps</p>
        <h2>The path of <em>an assignment.</em></h2>
        <p>A single registration moves through these quickly. A year of pending accounts takes longer, but the order stays the same.</p>

        <div class="choose-grid">
            <article class="choose-card">
                <h3>First conversation</h3>
                <p>You describe the business, the problem and any date that matters. Plain language is fine. We ask questions until the requirement is specific, and say if it isn’t something we handle.</p>
            </article>
            <article class="choose-card">
                <h3>Record check</h3>
                <p>We look at the registrations, books, returns or papers related to the work. Anything missing or mismatched goes on a list, so you know about it early.</p>
            </article>
            <article class="choose-card">
                <h3>Written scope</h3>
                <p>The scope sets out included work, documents you’ll supply, what you’ll receive, fees and known dependencies. Government charges and outside professional fees are shown separately.</p>
            </article>
            <article class="choose-card">
                <h3>Work and approval</h3>
                <p>Records are prepared or corrected. You review the figures and approve them before anything is filed or submitted in your name.</p>
            </article>
            <article class="choose-card">
                <h3>Handover and follow-up</h3>
                <p>You receive the final files and acknowledgements. Open items stay on a list with the next action. For regular work, the next cycle’s dates are agreed.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section--soft section--table">
    <div class="container long-copy home-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> Shared responsibility</p>
        <h2>Who does <em>what.</em></h2>
        <p>Work moves well when both sides know their part.</p>
        <div class="copy-table">
            <table>
                <thead><tr><th scope="col">Stage</th><th scope="col">You</th><th scope="col">Kukumuki</th></tr></thead>
                <tbody>
                    <tr><td>Start</td><td>Explain the requirement and the deadline</td><td>Clarify the question and confirm fit</td></tr>
                    <tr><td>Records</td><td>Share complete and genuine documents</td><td>Review them and list gaps</td></tr>
                    <tr><td>Scope</td><td>Confirm the work and fee</td><td>Put the scope in writing</td></tr>
                    <tr><td>Execution</td><td>Answer questions and approve figures</td><td>Prepare, reconcile and coordinate</td></tr>
                    <tr><td>Closure</td><td>Keep your copies and note future dates</td><td>Hand over files and report open items</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section">
    <div class="container long-copy home-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> Day to day</p>
        <h2>Sharing files <em>safely.</em></h2>
        <p>You can visit our KPHB office or send documents remotely through an agreed channel. Name one person at your end who can supply records and another, if needed, who approves them.</p>
        <p>Please don’t send passwords, OTPs or net banking details in messages. Keep your government portal logins linked to your own phone number and email.</p>
        <p>If your requirement changes midway, tell us. We’ll check what it affects and agree on any extra work before doing it.</p>
        <p><a class="text-link" href="<?= site_url('contact') ?>">Start with a conversation <i class="bi bi-arrow-right"></i></a></p>
    </div>
</section>

<?= view('Modules\Home\Views\why_choose_widget') ?>
