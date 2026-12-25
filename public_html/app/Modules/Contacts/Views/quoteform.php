<?php
$quoteServices = (new \Modules\Services\Models\ServiceModel())->getAll();
?>
<div class="quote-card">
    <div class="quote-card__head">
        <h2 class="quote-card__title">Get a Consultation</h2>
        <p>Tell us your requirement, we’ll get in touch shortly.</p>
    </div>

    <form id="quoteform" class="ajax-form quote-form" data-url="<?= site_url('contacts/booking') ?>" data-result="quoteformresults" onsubmit="return false;" novalidate>
        <input type="hidden" name="source" value="Quick Callback Form">
        <div class="quote-form__row">
            <div class="quote-field">
                <i class="bi bi-person" aria-hidden="true"></i>
                <input type="text" id="qf-name" name="name" placeholder=" " autocomplete="name" required>
                <label for="qf-name">Your Name</label>
            </div>
            <div class="quote-field">
                <i class="bi bi-telephone" aria-hidden="true"></i>
                <input type="tel" id="qf-phone" name="phone" placeholder=" " inputmode="numeric" maxlength="10" autocomplete="tel-national" required>
                <label for="qf-phone">Mobile Number</label>
            </div>
            <div class="quote-field quote-field--select">
                <i class="bi bi-building" aria-hidden="true"></i>
                <!-- Saved in the enquiry service field -->
                <select id="qf-service" name="service">
                    <option value=""></option>
                    <?php foreach ($quoteServices as $item): ?>
                        <option value="<?= esc($item['title'], 'attr') ?>"><?= esc($item['title']) ?></option>
                    <?php endforeach; ?>
                    <option value="Other">Other</option>
                </select>
                <label for="qf-service">Service Required</label>
            </div>
            <button type="submit" class="quote-form__submit">Request Callback <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
        </div>
        <div id="quoteformresults" aria-live="polite"></div>
    </form>
</div>
