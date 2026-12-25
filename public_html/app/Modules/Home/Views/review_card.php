<article class="home-review-card">
    <div class="home-review-card__header">
        <div class="home-review-card__author">
            <span class="review-avatar review-avatar--<?= esc($review['initialClass']) ?>"><?= esc($review['initial']) ?></span>
            <div>
                <strong><?= esc($review['name']) ?></strong>
                <small><?= esc($review['count']) ?></small>
            </div>
        </div>
        <span class="google-g" aria-label="Google">G</span>
    </div>
    <div class="home-review-card__stars" aria-label="5 out of 5 stars">
        <span>★★★★★</span>
        <small><?= esc($review['date']) ?></small>
    </div>
    <p><?= esc($review['text']) ?></p>
</article>
