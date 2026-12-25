<section class="section section--reviews" id="google-reviews">
    <div class="container">
        <div class="section-heading section-heading--split">
            <div>
                <p class="eyebrow"><span class="eyebrow__line"></span> Google reviews</p>
                <h2>What clients say<br><em>on Google.</em></h2>
            </div>
            <div class="section-heading__aside">
                <p>Open our Google listing to read reviews at the source.</p>
                <a class="text-link" href="https://maps.app.goo.gl/eDvb2HUAQS6eh1Tw5" target="_blank" rel="noopener noreferrer">
                    Read reviews on Google <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
        </div>

        <div class="google-review-shell">
            <button class="google-review-arrow google-review-arrow--prev" type="button" aria-label="Previous reviews">
                <i class="bi bi-chevron-left"></i>
            </button>
            <div class="home-review-grid" id="google-review-slider">
                <?php foreach (\Modules\Home\Models\GoogleReviews::all() as $review): ?>
                    <?= view('Modules\Home\Views\review_card', ['review' => $review]) ?>
                <?php endforeach; ?>
            </div>
            <button class="google-review-arrow google-review-arrow--next" type="button" aria-label="Next reviews">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>
</section>
