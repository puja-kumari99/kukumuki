<?php
$reviewServices = (new \Modules\Services\Models\ServiceModel())->getAll();
?>
<div class="modal fade quote-modal review-modal" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="quote-modal__head">
                <p class="quote-modal__eyebrow">Kukumuki · Hyderabad</p>
                <h2 id="reviewModalTitle">Write a Review</h2>
                <p>Tell others how your work with us went.</p>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="reviewForm" action="<?= site_url('reviews/submit') ?>" method="post" novalidate>
                    <fieldset class="star-input">
                        <legend>Your rating</legend>
                        <div class="star-input__stars">
                            <?php for ($star = 5; $star >= 1; $star--): ?>
                                <input type="radio" name="rating" value="<?= $star ?>" id="rv-star<?= $star ?>">
                                <label for="rv-star<?= $star ?>" title="<?= $star ?> out of 5"><i class="bi bi-star-fill" aria-hidden="true"></i><span class="visually-hidden"><?= $star ?> out of 5</span></label>
                            <?php endfor; ?>
                        </div>
                        <small class="review-error" data-error="rating"></small>
                    </fieldset>

                    <div class="quote-modal__grid">
                        <div class="quote-field quote-field--full">
                            <i class="bi bi-person" aria-hidden="true"></i>
                            <input type="text" id="rv-name" name="name" placeholder=" " autocomplete="name" maxlength="100">
                            <label for="rv-name">Your Name</label>
                            <small class="review-error" data-error="name"></small>
                        </div>
                        <div class="quote-field quote-field--full">
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <input type="email" id="rv-email" name="email" placeholder=" " autocomplete="email" maxlength="100">
                            <label for="rv-email">Email (not published)</label>
                            <small class="review-error" data-error="email"></small>
                        </div>
                        <div class="quote-field quote-field--select quote-field--full">
                            <i class="bi bi-building" aria-hidden="true"></i>
                            <select id="rv-service" name="service">
                                <option value=""></option>
                                <?php foreach ($reviewServices as $item): ?>
                                    <option value="<?= esc($item['title'], 'attr') ?>"><?= esc($item['title']) ?></option>
                                <?php endforeach; ?>
                                <option value="Other">Other</option>
                            </select>
                            <label for="rv-service">Service Used (optional)</label>
                        </div>
                        <div class="quote-field quote-field--full">
                            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                            <textarea id="rv-review" name="review" rows="3" placeholder=" " maxlength="1000"></textarea>
                            <label for="rv-review">Your Review</label>
                            <small class="review-error" data-error="review"></small>
                        </div>
                    </div>

                    <div class="review-captcha">
                        <span class="review-captcha__q" id="rv-captcha-q">Loading…</span>
                        <input type="text" id="rv-captcha" name="captcha" inputmode="numeric" autocomplete="off" maxlength="3" placeholder="Answer" aria-labelledby="rv-captcha-q">
                        <button type="button" class="review-captcha__refresh" id="rv-captcha-refresh" aria-label="New question"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></button>
                        <small class="review-error" data-error="captcha"></small>
                    </div>

                    <!-- Hidden field that people leave empty; bots tend to fill it -->
                    <div class="review-trap" aria-hidden="true">
                        <label>Leave this empty <input type="text" name="company_url" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <button type="submit" class="quote-form__submit">Submit Review <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                    <p class="review-status" role="status"></p>
                    <p class="quote-modal__note">Your review goes live right away. Please don’t include PAN, bank or private details.</p>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    (() => {
        const modal = document.getElementById('reviewModal');
        const form = document.getElementById('reviewForm');
        const button = form.querySelector('button[type="submit"]');
        const status = form.querySelector('.review-status');

        const captchaQ = document.getElementById('rv-captcha-q');
        const loadCaptcha = async (question) => {
            if (question) { captchaQ.textContent = question; return; }
            try {
                const res = await fetch('<?= site_url('reviews/captcha') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                captchaQ.textContent = (await res.json()).question;
            } catch (e) { captchaQ.textContent = 'Could not load. Tap refresh.'; }
        };
        document.getElementById('rv-captcha-refresh').addEventListener('click', () => loadCaptcha());
        modal.addEventListener('show.bs.modal', () => loadCaptcha());

        const clear = () => {
            form.querySelectorAll('[data-error]').forEach((el) => { el.textContent = ''; });
            status.textContent = '';
            status.classList.remove('is-error');
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            clear();
            button.disabled = true;
            status.textContent = 'Sending…';

            try {
                const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const result = await response.json();

                status.textContent = result.message || '';
                status.classList.toggle('is-error', !result.ok);
                Object.entries(result.errors || {}).forEach(([field, text]) => {
                    const slot = form.querySelector(`[data-error="${field}"]`);
                    if (slot) slot.textContent = text;
                });
                if (result.ok) { form.reset(); loadCaptcha(); }
                else { form.captcha.value = ''; loadCaptcha(result.captcha); }
            } catch (error) {
                status.textContent = 'Something went wrong. Please try again.';
                status.classList.add('is-error');
            }
            button.disabled = false;
        });

        modal.addEventListener('hidden.bs.modal', () => {
            form.reset();
            clear();
        });
    })();
</script>
