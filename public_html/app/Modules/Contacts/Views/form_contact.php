<?php
// Contact page form. Saved to the enquiries table with source "Contact Page".
?>
<form id="contactform" class="ajax-form contact-form" data-url="<?= site_url('contacts/contact') ?>" data-result="contactformresults" onsubmit="return false;">
    <input type="hidden" name="source" value="Contact Page">
    <div class="form-row">
        <div class="field-wrap">
            <label for="contact-name">Your name <span aria-hidden="true">*</span></label>
            <input id="contact-name" type="text" name="name" autocomplete="name" required>
        </div>
        <div class="field-wrap">
            <label for="contact-phone">Mobile number <span aria-hidden="true">*</span></label>
            <input id="contact-phone" type="tel" name="phone" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" autocomplete="tel-national" placeholder="10-digit number" required>
        </div>
    </div>
    <div class="field-wrap">
        <label for="contact-email">Email address <span class="optional">(optional)</span></label>
        <input id="contact-email" type="email" name="email" autocomplete="email">
    </div>
    <div class="field-wrap">
        <label for="contact-message">Your requirement</label>
        <textarea id="contact-message" name="message" rows="5" placeholder="For example: business registration, GST support, accounts or a financial plan."></textarea>
    </div>
    <button class="button" type="submit">Send consultation request <i class="bi bi-arrow-up-right"></i></button>
    <p class="form-note">Your details help us respond to this request. Please don’t include passwords, bank details or other sensitive information.</p>
    <div id="contactformresults" aria-live="polite"></div>
</form>
