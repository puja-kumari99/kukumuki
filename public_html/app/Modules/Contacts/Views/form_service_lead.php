<?php
// Service page "Get help" form. Expects $leadService (service name, with city when there is one).
// Saved to the enquiries table with source "Service Page".
?>
<form id="svc-lead-form" class="ajax-form" data-url="<?= site_url('contacts/booking') ?>" data-result="svc-lead-result" onsubmit="return false;" novalidate>
    <input type="hidden" name="source" value="Service Page">
    <input type="hidden" name="service" value="<?= esc($leadService ?? '', 'attr') ?>">
    <div class="quote-field">
        <i class="bi bi-person" aria-hidden="true"></i>
        <input type="text" id="sl-name" name="name" placeholder=" " autocomplete="name" required>
        <label for="sl-name">Your Name</label>
    </div>
    <div class="quote-field">
        <i class="bi bi-telephone" aria-hidden="true"></i>
        <input type="tel" id="sl-phone" name="phone" placeholder=" " inputmode="numeric" maxlength="10" autocomplete="tel-national" required>
        <label for="sl-phone">Mobile Number</label>
    </div>
    <!-- Saved with the enquiry message -->
    <label class="svc-switch">
        <span>Get updates on <i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp</span>
        <input type="checkbox" role="switch" name="message" value="Send updates on WhatsApp">
    </label>
    <button type="submit" class="svc-lead__submit">Request Callback <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
    <div id="svc-lead-result" aria-live="polite"></div>
</form>
