<section class="page-intro">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow__line"></span> Google reviews</p>
        <h1>Client reviews of <em>Kukumuki.</em></h1>
        <p>Feedback shared about our Hyderabad office. You can read reviews at the source, or add your own, on our Google listing.</p>
        <button class="button button--accent" type="button" data-bs-toggle="modal" data-bs-target="#reviewModal">Write a Review <i class="bi bi-pencil-square"></i></button>
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>">Home</a><span>/</span><span aria-current="page">Reviews</span></nav>
    </div>
</section>

<section class="section" id="website-reviews">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow"><span class="eyebrow__line"></span> Website reviews</p>
            <h2>Reviews shared <em>on this website.</em></h2>
            <p>Reviews from people who have worked with Kukumuki.</p>
        </div>

        <?php if ($siteReviews === []): ?>
            <div class="review-empty">
                <i class="bi bi-chat-square-heart" aria-hidden="true"></i>
                <p>No website reviews have been published yet. If you've worked with us, you can write the first one.</p>
            </div>
        <?php else: ?>
            <div class="review-wall">
                <?php foreach ($siteReviews as $review): ?>
                    <article class="home-review-card">
                        <div class="home-review-card__header">
                            <div class="home-review-card__author">
                                <span class="review-avatar"><?= esc(mb_strtoupper(mb_substr($review['name'], 0, 1))) ?></span>
                                <div>
                                    <strong><?= esc($review['name']) ?></strong>
                                    <small><?= esc($review['r_title'] !== '' ? $review['r_title'] : 'Client review') ?></small>
                                </div>
                            </div>
                        </div>
                        <?php $stars = max(1, min(5, (int) $review['stars'])); ?>
                        <div class="home-review-card__stars" aria-label="<?= $stars ?> out of 5 stars">
                            <span><?= str_repeat('★', $stars) . str_repeat('☆', 5 - $stars) ?></span>
                            <small><?= esc(date('j M Y', strtotime($review['posted_date']))) ?></small>
                        </div>
                        <p><?= esc($review['r_desc']) ?></p>
                        <?php if (!empty(trim((string) $review['admin_reply'])) && strtolower(trim($review['admin_reply'])) !== 'null'): ?>
                            <div class="review-reply"><strong>Reply from Kukumuki</strong><?= esc($review['admin_reply']) ?></div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="review-actions">
            <button class="button" type="button" data-bs-toggle="modal" data-bs-target="#reviewModal">Write a Review <i class="bi bi-pencil-square"></i></button>
        </div>
    </div>
</section>

<section class="section section--soft">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow"><span class="eyebrow__line"></span> In their words</p>
            <h2>What clients say <em>on Google.</em></h2>
            <p>Reviews from our Google listing.</p>
        </div>

        <div class="review-wall">
            <?php foreach ($reviews as $review): ?>
                <?= view('Modules\Home\Views\review_card', ['review' => $review]) ?>
            <?php endforeach; ?>
        </div>

        <div class="review-actions">
            <a class="button" href="<?= esc($googleUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer">Read reviews on Google <i class="bi bi-arrow-up-right"></i></a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container long-copy home-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> Worked with us?</p>
        <h2>Share your <em>feedback.</em></h2>
        <p>You can <button class="link-button" type="button" data-bs-toggle="modal" data-bs-target="#reviewModal">write a review here</button> or on our <a href="<?= esc($googleUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer">Google listing</a>. Mention the type of work, such as GST, accounting or registration, and how the process went. Please leave out PAN, bank details and other private information.</p>
        <p>If something didn't go as expected, you can also call us on <a href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><?= esc(site_contact('phone')) ?></a>, so we can look into it.</p>
    </div>
</section>

<?= view('Modules\Contacts\Views\review_modal') ?>

<?= view('Modules\Home\Views\why_choose_widget') ?>
