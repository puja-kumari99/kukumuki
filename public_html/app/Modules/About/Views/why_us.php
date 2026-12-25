<?php /** Why Us: practical reasons, stated without claims that can't be shown. */ ?>
<section class="page-intro">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow__line"></span> Why Kukumuki</p>
        <h1>Practical reasons to <em>work with us.</em></h1>
        <p>No big promises. Here is how we try to make the work clear for you, and how you can check it.</p>
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><span>/</span><span aria-current="page">Why Us</span></nav>
    </div>
</section>

<section class="section">
    <div class="container long-copy home-copy home-copy--wide">
        <p class="eyebrow"><span class="eyebrow__line"></span> What you can expect</p>
        <h2>Six things we <em>hold ourselves to.</em></h2>
        <p>Ask us about any of these in the first conversation.</p>

        <div class="service-links why-grid">
            <article>
                <i class="bi bi-diagram-3" aria-hidden="true"></i>
                <h3>The connected view</h3>
                <p>A funding plan depends on accounts, and a GST issue can start in billing. We look at the related records, not only one form.</p>
            </article>
            <article>
                <i class="bi bi-file-earmark-check" aria-hidden="true"></i>
                <h3>Scope before work</h3>
                <p>You see what is included, what you need to supply and what you’ll receive before we begin.</p>
            </article>
            <article>
                <i class="bi bi-cash-stack" aria-hidden="true"></i>
                <h3>Separate charges</h3>
                <p>Government fees and outside professional fees are listed apart from our fee unless clearly included.</p>
            </article>
            <article>
                <i class="bi bi-list-check" aria-hidden="true"></i>
                <h3>Visible pending items</h3>
                <p>Missing documents and unmatched figures are listed openly, with the next step against each.</p>
            </article>
            <article>
                <i class="bi bi-signpost-split" aria-hidden="true"></i>
                <h3>Straight about limits</h3>
                <p>When a matter needs an auditor, advocate or another qualified adviser, we say so.</p>
            </article>
            <article>
                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                <h3>A place to visit</h3>
                <p>Our office is in KPHB Colony, beside GHMC NTR Park, Hyderabad. Remote support is available too.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section--soft">
    <div class="container long-copy home-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> Check for yourself</p>
        <h2>Don’t take <em>our word alone.</em></h2>
        <p>Read what clients have written on our <a href="<?= site_url('reviews') ?>">reviews page</a> and on Google. Then call us with your actual question and judge the answers.</p>
        <p>Compare us with others on the same points: the scope in writing, who does the work, what happens if records are incomplete and how you’ll be updated.</p>
    </div>
</section>

<section class="section">
    <div class="container long-copy home-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> A fair note</p>
        <h2>When we may <em>not be the right fit.</em></h2>
        <ul>
            <li>You need a guaranteed approval, refund or loan. No consultant controls those decisions.</li>
            <li>You want figures filed that the records don’t support.</li>
            <li>Your matter needs only statutory audit or courtroom representation.</li>
        </ul>
        <p>In other cases, tell us what you’re working on. See <a href="<?= site_url('what-we-do') ?>">what we do</a> or <a href="<?= site_url('how-we-work') ?>">how we work</a>.</p>
    </div>
</section>

<?= view('Modules\Home\Views\why_choose_widget') ?>
